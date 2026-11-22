<?php

namespace App\Actions;

use App\Models\Enrollment;
use App\Models\LearningEvent;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\User;
use App\Services\StudentProgress;

/** إنهاء موديول: بيسجّل الحدث، ولو ده آخر موديول أساسي في الكورس بيكمّل التسجيل */
class CompleteModule
{
    public function __construct(private StudentProgress $progress) {}

    public function handle(User $user, Module $module): ModuleProgress
    {
        $record = ModuleProgress::forUser($user, $module);

        if ($record->status !== 'completed') {
            $record->markCompleted();
            LearningEvent::record('module.completed', [], $user->id, $module->workshop_session_id, $module->id);
        }

        $this->completeEnrollmentIfFinished($user, $module);

        return $record;
    }

    private function completeEnrollmentIfFinished(User $user, Module $module): void
    {
        $course = $module->session?->course;

        if (! $course) {
            return;
        }

        $stats = $this->progress->forCourse($user, $course);

        if ($stats['total'] === 0 || $stats['done'] < $stats['total']) {
            return;
        }

        $enrollment = Enrollment::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();

        if ($enrollment) {
            $enrollment->forceFill(['status' => 'completed', 'completed_at' => now()])->save();
            LearningEvent::record('course.completed', ['course_id' => $course->id], $user->id, $module->workshop_session_id);
        }
    }
}
