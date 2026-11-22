<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleProgress extends Model
{
    use HasFactory;

    // لارفيل كان هيخمّنها module_progresses
    protected $table = 'module_progress';

    // status وneeds_review وcompleted_at بيتحددوا من الكود.
    protected $fillable = ['progress_percentage', 'last_position'];

    protected function casts(): array
    {
        return [
            'progress_percentage' => 'integer',
            'last_position' => 'integer',
            'needs_review' => 'boolean',
            'last_seen_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /** تقدّم الطالب في الموديول (بينشئه لو مش موجود) */
    public static function forUser(User $user, Module $module): self
    {
        return static::where('user_id', $user->id)->where('module_id', $module->id)->first()
            ?? static::forceCreate(['user_id' => $user->id, 'module_id' => $module->id])->refresh();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /** تحديث موضع الفيديو والنسبة أثناء المشاهدة (النسبة ما بتقلّش لو الطالب رجّع الفيديو) */
    public function recordPosition(int $seconds, int $percentage): void
    {
        $this->forceFill([
            'last_position' => $seconds,
            'progress_percentage' => max((int) $this->progress_percentage, max(0, min(100, $percentage))),
            'status' => $this->status === 'completed' ? 'completed' : 'in_progress',
            'last_seen_at' => now(),
        ])->save();
    }

    public function markCompleted(): void
    {
        $this->forceFill([
            'status' => 'completed',
            'progress_percentage' => 100,
            'needs_review' => false,
            'last_seen_at' => now(),
            'completed_at' => now(),
        ])->save();
    }
}
