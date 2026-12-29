<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Throwable;

class TimeHelper
{
    public static function wib(?string $timestamp, string $format = 'd M Y H:i'): ?string
    {
        if (blank($timestamp)) {
            return null;
        }

        try {
            $timezone = config('app.timezone', 'Asia/Jakarta');

            return Carbon::parse($timestamp)
                ->timezone($timezone)
                ->format($format) . ' WIB';
        } catch (Throwable) {
            return null;
        }
    }
}
