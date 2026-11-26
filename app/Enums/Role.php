<?php

namespace App\Enums;

enum Role: string
{
    case Student = 'student';
    case Teacher = 'teacher';
    case Advisor = 'advisor';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';

    public function label(): string
    {
        return match ($this) {
            self::Student => __('طالب'),
            self::Teacher => __('مدرّس'),
            self::Advisor => __('مرشد أكاديمي'),
            self::Admin => __('أدمن'),
            self::SuperAdmin => __('سوبر أدمن'),
        };
    }

    /** اللوحة اللي بيتحوّل لها كل دور بعد الدخول */
    public function home(): string
    {
        return match ($this) {
            self::Student => '/student',
            self::Teacher => '/teacher',
            self::Advisor, self::Admin, self::SuperAdmin => '/admin',
        };
    }
}
