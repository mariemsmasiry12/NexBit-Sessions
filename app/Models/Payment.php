<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use AuditsChanges, BelongsToInstitution, HasFactory;

    // المبلغ والحالة والمرجع والمستخدم بيتحددوا من الكود، مش من الفورم.
    protected $fillable = ['payment_method', 'receipt_path', 'notes'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    // أي تغيير في الحالة أو المبلغ بيتسجّل
    public function auditedAttributes(): array
    {
        return [
            'status' => 'payment.status_changed',
            'amount' => 'payment.amount_changed',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    // الأدمن اللي سجّل الدفع اليدوي
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function markPaid(): void
    {
        $this->forceFill(['status' => 'paid', 'paid_at' => now()])->save();
    }
}
