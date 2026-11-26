<?php

namespace App\Filament\Resources\Cohorts\Pages;

use App\Filament\Resources\Cohorts\CohortResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCohort extends CreateRecord
{
    protected static string $resource = CohortResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return Model::unguarded(fn () => static::getModel()::create($data));
    }
}