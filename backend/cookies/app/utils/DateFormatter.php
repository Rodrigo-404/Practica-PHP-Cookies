<?php

namespace utils;

use DateTimeZone;

class DateFormatter
{
    public static function formatToLocalDate(int $time): string {
        $stringDate = date("D, d M Y H:i:s", $time);
        $date = date_create($stringDate, DateTimeZone::EUROPE);

        return date_format($date, "d/m/Y");
    }

    public static function getDateTime($time): string {
        return self::formatToLocalDate($time) . " " .
            TimeFormatter::formatToTime($time);
    }
}