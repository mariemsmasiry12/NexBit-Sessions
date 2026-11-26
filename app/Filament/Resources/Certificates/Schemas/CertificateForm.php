<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('course_id')
                    ->required()
                    ->numeric(),
                TextInput::make('certificate_number')
                    ->required(),
                DatePicker::make('issued_at')
                    ->required(),
                TextInput::make('certificate_url')
                    ->url(),
                Select::make('institution_id')
                    ->relationship('institution', 'name'),
            ]);
    }
}
