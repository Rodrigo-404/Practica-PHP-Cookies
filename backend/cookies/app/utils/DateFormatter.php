<?php
namespace utils;

use DateTime;
use DateTimeZone;

class DateFormatter
{
    public static function formatToLocalDate(int $time): string {
        $date = (new DateTime("@$time"))
            ->setTimezone(new DateTimeZone("Europe/Madrid"));

        return date_format($date, "d/m/Y");
    }

    public static function getDateTime($time): string {
        return self::formatToLocalDate($time) . " " .
            TimeFormatter::formatToLocalTime($time);
    }
}