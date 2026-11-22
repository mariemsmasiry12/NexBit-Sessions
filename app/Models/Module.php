<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** جزء من السيشن: Core (أساسي) أو Extended (إضافي) */
class Module extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'kind', 'position', 'minutes', 'content'];

    protected function casts(): array
    {
        return ['content' => 'array'];
    }

    public function session()
    {
        return $this->belongsTo(WorkshopSession::class, 'workshop_session_id');
    }

    public function progress()
    {
        return $this->hasMany(ModuleProgress::class);
    }
}
