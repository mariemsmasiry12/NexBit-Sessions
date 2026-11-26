<?php

namespace App\Actions;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Str;

class IssueCertificate
{
    public function handle(User $actor, Enrollment $enrollment): Certificate
    {
        if (! $actor->isAdmin()) {
            throw new AuthorizationException(__('غير مصرّح لك بإصدار الشهادات'));
        }

        if ($enrollment->status !== 'completed') {
            throw new AuthorizationException(__('الشهادة تتصدر للتسجيلات المكتملة فقط'));
        }

        // firstOrCreate: لو الشهادة اتصدرت قبل كده ترجع نفس الشهادة ومتتكررش
        return Certificate::unguarded(fn () => Certificate::firstOrCreate(
            ['student_id' => $enrollment->student_id, 'course_id' => $enrollment->course_id],
            ['certificate_number' => $this->generateNumber(), 'issued_at' => today()],
        ));
    }

    private function generateNumber(): string
    {
        do {
            $number = 'NXB-' . now()->format('Y') . '-' . strtoupper(Str::random(8));
        } while (Certificate::withoutGlobalScopes()->where('certificate_number', $number)->exists());

        return $number;
    }
}