<?php

namespace App\Filament\Resources\Enrollments\Pages;

use App\Filament\Resources\Enrollments\EnrollmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditEnrollment extends EditRecord
{
    protected static string $resource = EnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
{
    // الإكمال بيتسجّل وقته تلقائيًا
    if ($data['status'] === 'completed' && $record->completed_at === null) {
        $data['completed_at'] = now();
    }

    return Model::unguarded(fn () => parent::handleRecordUpdate($record, $data));
}
    
}
