<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory, BelongsToInstitution;

    // instructor_id وstatus وinstitution_id مش fillable: بيتحددوا من الكود مش من الفورم.
    protected $fillable = [
        'category_id',
        'track_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'price',
        'level',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    // سيشنات الكورس بالترتيب
    public function sessions()
    {
        return $this->hasMany(WorkshopSession::class)->orderBy('number');
    }

    public function cohorts()
    {
        return $this->hasMany(Cohort::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
