<?php

namespace App\Models;

use App\Models\Concerns\BelongsToInstitution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use BelongsToInstitution, HasFactory;

    // الشهادات بتتصدر من النظام بس، فمفيش fillable.
    protected $fillable = [];

    protected function casts(): array
    {
        return ['issued_at' => 'date'];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
