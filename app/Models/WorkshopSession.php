<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// الاسم WorkshopSession لأن Session محجوز للارفيل
class WorkshopSession extends Model
{
    use BelongsToInstitution, HasFactory;

    // status وcourse_id وcreated_by بيتحددوا من الكود (نشر السيشن إجراء مخصوص).
    protected $fillable = ['number', 'title', 'slug', 'summary', 'estimated_minutes'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('position');
    }
}
