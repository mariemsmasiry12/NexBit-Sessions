<?php

namespace App\Models\Scopes;

use App\Support\CurrentInstitution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class InstitutionScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if ($id = CurrentInstitution::id()) {
            $builder->where($model->getTable().'.institution_id', $id);
        }
    }
}
