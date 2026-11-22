<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\User;

/**
 * حسابات تقدّم الطالب. كلها بتاخد الطالب كباراميتر (من المستخدم المسجّل دخوله)،
 * فمفيش مكان بيقرأ ID من الرابط.
 *
 * نسبة الكورس = الموديولات الأساسية (Core) المكتملة ÷ كل الموديولات الأساسية
 * في السيشنات المنشورة. الـ Extended اختيارية فمش بتدخل في النسبة.
 */
class StudentProgress
{
    /** @return array{total:int, done:int, percentage:int} */
    public function forCourse(User $user, Course $course): array
    {
        $moduleIds = Module::where('kind', 'core')
            ->whereHas('session', fn ($q) => $q->where('course_id', $course->id)->where('status', 'published'))
            ->pluck('id');

        $total = $moduleIds->count();
        $done = $total === 0 ? 0 : ModuleProgress::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereIn('module_id', $moduleIds)
            ->count();

        return [
            'total' => $total,
            'done' => $done,
            'percentage' => $total === 0 ? 0 : intdiv($done * 100, $total),
        ];
    }

    /** "كمّل من حيث وقفت": آخر موديول بيتفرّج عليه، أو أول موديول أساسي لسه ما خلّصهوش */
    public function continueLearning(User $user): ?array
    {
        $resume = ModuleProgress::with('module.session.course')
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->orderByDesc('last_seen_at')
            ->first();

        if ($resume?->module?->session) {
            return [
                'state' => 'resume',
                'module' => $resume->module,
                'session' => $resume->module->session,
                'course' => $resume->module->session->course,
                'percentage' => $resume->progress_percentage,
                'position' => $resume->last_position,
            ];
        }

        $completed = ModuleProgress::where('user_id', $user->id)->where('status', 'completed')->pluck('module_id');
        $courseIds = $user->enrollments()->pluck('course_id');

        $next = Module::with('session.course')
            ->where('kind', 'core')
            ->whereNotIn('id', $completed)
            ->whereHas('session', fn ($q) => $q->where('status', 'published')->whereIn('course_id', $courseIds))
            ->get()
            ->sortBy(fn (Module $m) => [$m->session->course_id, $m->session->number, $m->position])
            ->first();

        return $next ? [
            'state' => 'start',
            'module' => $next,
            'session' => $next->session,
            'course' => $next->session->course,
            'percentage' => 0,
            'position' => 0,
        ] : null;
    }

    /** المفاهيم المحتاجة مراجعة */
    public function needsReview(User $user)
    {
        return ModuleProgress::with('module.session')
            ->where('user_id', $user->id)
            ->where('needs_review', true)
            ->latest('last_seen_at')
            ->get()
            ->filter(fn (ModuleProgress $p) => $p->module?->session);
    }
}
