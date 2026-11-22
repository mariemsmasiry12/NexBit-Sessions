<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** مستوى: Foundations / Builder / Engineer / Professional */
class Track extends Model
{
    use HasFactory, BelongsToInstitution;

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
