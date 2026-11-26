<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, Certificate $certificate): bool
    {
        return $actor->isAdmin() || $actor->id === $certificate->student_id;
    }
}