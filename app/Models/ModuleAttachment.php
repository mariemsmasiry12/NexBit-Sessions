<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleAttachment extends Model
{
    // المرفقات بتتضاف من النظام/الأدمن بس
    protected $fillable = [];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
