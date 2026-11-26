<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Enrollment;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['recorded_by'] = auth()->id();
        $data['enrollment_id'] = Enrollment::where('student_id', $data['student_id'])
            ->where('course_id', $data['course_id'])
            ->value('id');

        if ($data['status'] === 'paid') {
            $data['paid_at'] = now();
        }

        return Model::unguarded(fn () => static::getModel()::create($data));
    }
}