<?php

namespace App\Support;

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class Jalali
{
    /** میلادی → شمسی برای نمایش. مثال: 1403/07/15 */
    public static function date(?Carbon $date, string $format = 'Y/m/d'): ?string
    {
        return $date ? Jalalian::fromCarbon($date)->format($format) : null;
    }

    public static function dateTime(?Carbon $date, string $format = 'Y/m/d H:i'): ?string
    {
        return $date ? Jalalian::fromCarbon($date)->format($format) : null;
    }

    /** نام روز فارسی. مثال: «سه‌شنبه» */
    public static function dayName(?Carbon $date): ?string
    {
        return $date ? Jalalian::fromCarbon($date)->format('l') : null;
    }
}
