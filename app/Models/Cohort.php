<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cohort extends Model
{
    use BelongsToInstitution, HasFactory;

    // join_code وteacher_id وcourse_id بيتحددوا من الكود.
    protected $fillable = ['name', 'max_members', 'starts_at', 'ends_at', 'is_open'];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'max_members' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Cohort $cohort) {
            $cohort->join_code ??= static::generateJoinCode();
        });
    }

    /** كود من 8 حروف وأرقام من غير الحروف المتشابهة (0/O و1/I) */
    public static function generateJoinCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (static::withoutGlobalScopes()->where('join_code', $code)->exists());

        return $code;
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'cohort_members')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function isFull(): bool
    {
        return $this->max_members !== null && $this->members()->count() >= $this->max_members;
    }

    public function canJoin(): bool
    {
        return $this->is_open
            && ! $this->isFull()
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }
}
