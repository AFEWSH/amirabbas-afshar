<?php

namespace App\Filament\Support;

use DateTimeInterface;
use Illuminate\Support\Carbon;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

class JalaliDate
{
    public const TIMEZONE = 'Asia/Tehran';

    public static function date(DateTimeInterface|string $state): string
    {
        return CalendarUtils::convertNumbers(Jalalian::fromCarbon(Carbon::parse($state))->format('Y/m/d'));
    }

    public static function dateTime(DateTimeInterface|string $state): string
    {
        $date = Carbon::parse($state)->setTimezone(self::TIMEZONE);

        return self::date($date).'، '.CalendarUtils::convertNumbers($date->format('H:i:s'));
    }
}
