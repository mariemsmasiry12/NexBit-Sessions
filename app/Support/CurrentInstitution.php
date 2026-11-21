<?php

namespace App\Support;

use App\Models\Institution;

/**
 * المكان الوحيد اللي بيحدد المؤسسة الحالية.
 * النهارده: مؤسسة ثابتة من الإعدادات. بعدين: من الدومين أو المستخدم.
 */
class CurrentInstitution
{
    private static ?Institution $cached = null;

    public static function get(): ?Institution
    {
        return self::$cached ??= Institution::where('slug', config('nexbit.institution_slug'))->first();
    }

    public static function id(): ?int
    {
        return self::get()?->id;
    }

    public static function forget(): void
    {
        self::$cached = null;
    }
}
