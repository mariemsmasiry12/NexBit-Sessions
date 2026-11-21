
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'certificate_number',
        'issued_at',
        'certificate_url',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
        ];
    }

    // Certificate belongs to one student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Certificate belongs to one course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
