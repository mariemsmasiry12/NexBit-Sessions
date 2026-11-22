<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Model;

class LearningEvent extends Model
{
    use BelongsToInstitution;

    public $timestamps = false;

    protected $fillable = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    public static function record(
        string $type,
        array $payload = [],
        ?int $userId = null,
        ?int $sessionId = null,
        ?int $moduleId = null,
    ): self {
        return static::forceCreate([
            'institution_id' => CurrentInstitution::id(),
            'user_id' => $userId ?? auth()->id(),
            'workshop_session_id' => $sessionId,
            'module_id' => $moduleId,
            'event_type' => $type,
            'payload' => $payload ?: null,
            'occurred_at' => now(),
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
