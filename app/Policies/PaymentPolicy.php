<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /** الدفع يشوفه صاحبه والأدمن بس (المدرّس والمرشد لأ) */
    public function view(User $actor, Payment $payment): bool
    {
        return $actor->id === $payment->student_id || $actor->isAdmin();
    }

    /** تسجيل الدفع وتغييره للأدمن بس */
    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, Payment $payment): bool
    {
        return $actor->isAdmin();
    }

public function viewAny(User $actor): bool
{
    return $actor->isAdmin();
}

}
