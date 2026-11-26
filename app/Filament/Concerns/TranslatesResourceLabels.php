<?php

namespace App\Filament\Concerns;

trait TranslatesResourceLabels
{
    public static function getModelLabel(): string
    {
        return __(static::$labelSingular);
    }

    public static function getPluralModelLabel(): string
    {
        return __(static::$labelPlural);
    }
}