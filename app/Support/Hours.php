<?php

namespace App\Support;

class Hours
{
    public static function minutes(string $timeIn, string $timeOut): int
    {
        return self::toMinutes($timeOut) - self::toMinutes($timeIn);
    }

    public static function total(iterable $entries): float
    {
        $minutes = 0;

        foreach ($entries as $entry) {
            $minutes += self::minutes($entry->time_in, $entry->time_out);
        }

        return round($minutes / 60, 2);
    }

    private static function toMinutes(string $time): int
    {
        return ((int) substr($time, 0, 2)) * 60 + (int) substr($time, 3, 2);
    }
}
