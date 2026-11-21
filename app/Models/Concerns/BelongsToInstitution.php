<?php

namespace App\Models\Concerns;

use App\Models\Institution;
use App\Models\Scopes\InstitutionScope;
use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToInstitution
{
    public static function bootBelongsToInstitution(): void
    {
        static::addGlobalScope(new InstitutionScope);

        static::creating(function ($model) {
            $model->institution_id ??= CurrentInstitution::id();
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
