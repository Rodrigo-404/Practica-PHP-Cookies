<?php

namespace utils;

use DateTimeZone;

class TimeFormatter
{
    public static function formatToTime(int $time): string {
        $stringDate = date("D, d M Y H:i:s", $time);
        $date = date_create($stringDate, DateTimeZone::EUROPE);

        return date_format($date, "H:i:s");
    }
}