
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'rating',
        'comment',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    // Review belongs to one student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Review belongs to one course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
