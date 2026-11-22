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
        $find = fn () => Institution::where('slug', config('nexbit.institution_slug'))->first();

        // في الاختبارات ما بنخزّنش، لأن الداتابيز بتتمسح بين كل اختبار.
        if (app()->runningUnitTests()) {
            return $find();
        }

        return self::$cached ??= $find();
    }

    public static function id(): ?int
    {
        return self::get()?->id;
    }

    /** يرجّع المؤسسة الحالية ولو مش موجودة ينشئها (للـ Factories والاختبارات). */
    public static function ensure(): Institution
    {
        return self::get() ?? self::$cached = Institution::create([
            'name' => 'NexBit',
            'slug' => config('nexbit.institution_slug'),
        ]);
    }

    public static function forget(): void
    {
        self::$cached = null;
    }
}
