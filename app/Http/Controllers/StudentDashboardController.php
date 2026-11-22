<?php

namespace App\Http\Controllers;

use App\Models\ModuleProgress;
use App\Services\StudentProgress;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function __invoke(Request $request, StudentProgress $progress)
    {
        // كل حاجة بتتحسب من المستخدم المسجّل دخوله، مش من ID في الرابط
        $user = $request->user();

        $courses = $user->enrollments()->with('course')->latest('enrolled_at')->get()
            ->filter(fn ($enrollment) => $enrollment->course)
            ->map(fn ($enrollment) => [
                'course' => $enrollment->course,
                'progress' => $progress->forCourse($user, $enrollment->course),
            ])->values();

        return view('student.dashboard', [
            'user' => $user,
            'courses' => $courses,
            'continue' => $progress->continueLearning($user),
            'review' => $progress->needsReview($user),
            'cohorts' => $user->cohorts()->with(['course', 'teacher'])->get(),
            'certificates' => $user->certificates()->with('course')->latest('issued_at')->get(),
            'stats' => [
                'courses' => $courses->count(),
                'average' => $courses->isEmpty() ? 0 : intdiv((int) $courses->sum(fn ($c) => $c['progress']['percentage']), $courses->count()),
                'modules_done' => ModuleProgress::where('user_id', $user->id)->where('status', 'completed')->count(),
                'certificates' => $user->certificates()->count(),
            ],
        ]);
    }
}
