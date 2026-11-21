
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'instructor_id',
        'category_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'price',
        'level',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // Course instructor
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // Course category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Course lessons
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // Course enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Course reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Course certificates
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    // Course payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
