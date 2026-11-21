
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'enrolled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Enrollment belongs to one student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Enrollment belongs to one course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
