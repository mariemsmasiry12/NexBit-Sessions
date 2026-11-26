<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /** الطالب يعدّل ويحذف تقييمه هو بس، والأدمن يحذف أي تقييم (مراجعة) */
    public function update(User $actor, Review $review): bool
    {
        return $actor->id === $review->student_id;
    }

    public function delete(User $actor, Review $review): bool
    {
        return $actor->id === $review->student_id || $actor->isAdmin();
    }

    public function viewAny(User $actor): bool
{
    return $actor->isAdmin();
}

}
