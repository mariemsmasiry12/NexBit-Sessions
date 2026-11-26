<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\CourseResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateCourse extends CreateRecord
{
    protected static string $resource = CourseResource::class;

    // instructor_id وstatus مش fillable في الموديل (حماية للكود العادي).
    // هنا الأدمن بس هو اللي بيوصل، فبنسمح بيهم من اللوحة بس.
    protected function handleRecordCreation(array $data): Model
    {
        return Model::unguarded(fn () => static::getModel()::create($data));
    }
}