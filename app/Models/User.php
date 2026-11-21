<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use App\Models\Concerns\HasRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, BelongsToInstitution, HasRole;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Courses created by this instructor
    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // Courses the student enrolled in
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    // Student lesson progress
    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class, 'student_id');
    }

    // Student reviews
    public function reviews()
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    // Student certificates
    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'student_id');
    }

    // Student payments
    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    // User notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }
}