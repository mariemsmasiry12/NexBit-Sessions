
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_id',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    // Payment belongs to one student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Payment belongs to one course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
