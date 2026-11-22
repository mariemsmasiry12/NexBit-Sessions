<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleNote extends Model
{
    // user_id وmodule_id بيتحددوا من الكود
    protected $fillable = ['body'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
