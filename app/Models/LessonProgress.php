<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $fillable = [
        'student_id',
        'lesson_id',
        'last_position',
        'progress_percentage',
        'is_completed',
        'last_accessed_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'last_position' => 'integer',
            'progress_percentage' => 'integer',
            'is_completed' => 'boolean',
            'last_accessed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
