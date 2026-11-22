<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use App\Models\Concerns\HasRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, BelongsToInstitution, HasRole;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // الكورسات اللي المستخدم ده مدرّسها
    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // الكوهورتات اللي المستخدم ده مدرّسها
    public function taughtCohorts()
    {
        return $this->hasMany(Cohort::class, 'teacher_id');
    }

    // الكوهورتات اللي الطالب منضم لها
    public function cohorts()
    {
        return $this->belongsToMany(Cohort::class, 'cohort_members')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    public function moduleProgress()
    {
        return $this->hasMany(ModuleProgress::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class, 'student_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    // notifications() جاية من Notifiable (جدول لارفيل القياسي)
}
