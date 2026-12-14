<?php
namespace utils;

use DateTime;
use DateTimeZone;

class TimeFormatter
{
    public static function formatToLocalTime(int $time): string {
        $date = (new DateTime("@$time"))
            ->setTimezone(new DateTimeZone("Europe/Madrid"));

        return date_format($date, "H:i:s");
    }
}