<?php

namespace App\Models;

use App\Support\ModuleBlocks;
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

    /** بلوكات المحتوى (قايمة فاضية لو مفيش) */
    public function blocks(): array
    {
        return $this->content['blocks'] ?? [];
    }

    /** الطريقة المعتمدة لكتابة المحتوى: بتتحقق من الصيغة الأول */
    public function setBlocks(array $blocks): static
    {
        ModuleBlocks::validate($blocks);
        $this->content = ['blocks' => array_values($blocks)];

        return $this;
    }

    public function session()
    {
        return $this->belongsTo(WorkshopSession::class, 'workshop_session_id');
    }

    public function progress()
    {
        return $this->hasMany(ModuleProgress::class);
    }

    public function attachments()
    {
        return $this->hasMany(ModuleAttachment::class)->orderBy('position');
    }

    public function notes()
    {
        return $this->hasMany(ModuleNote::class);
    }
}
