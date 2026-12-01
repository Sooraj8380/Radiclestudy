<?php

namespace App\Services;

use Carbon\Carbon;

class TimezoneService
{
    /**
     * Map common labels, abbreviations, or countries to standard IANA timezone identifiers.
     */
    public static function normalizeTimezone(?string $tz, ?string $country = null): string
    {
        $tz = trim((string)$tz);
        $country = strtolower(trim((string)$country));

        // 1. Direct label mapping
        $labelMap = [
            'IST (GMT+5:30)'       => 'Asia/Kolkata',
            'IST'                  => 'Asia/Kolkata',
            'MMT (GMT+5:00)'       => 'Indian/Maldives', // Maldives Time (UTC+5)
            'MVT'                  => 'Indian/Maldives',
            'GST (GMT+4:00)'       => 'Asia/Dubai',
            'GST'                  => 'Asia/Dubai',
            'SGT (GMT+8:00)'       => 'Asia/Singapore',
            'SGT'                  => 'Asia/Singapore',
            'BST (GMT+6:00)'       => 'Asia/Dhaka',
            'BST'                  => 'Asia/Dhaka',
            'PKT (GMT+5:00)'       => 'Asia/Karachi',
            'PKT'                  => 'Asia/Karachi',
            'GMT (GMT+0:00)'       => 'Europe/London',
            'GMT'                  => 'UTC',
            'UTC'                  => 'UTC',
        ];

        if (!empty($tz) && isset($labelMap[$tz])) {
            return $labelMap[$tz];
        }

        // 2. Direct match in standard IANA identifiers
        $allIdentifiers = timezone_identifiers_list();
        if (!empty($tz) && in_array($tz, $allIdentifiers, true)) {
            return $tz;
        }

        // 3. Fallback by Country if timezone is empty or unrecognized
        $countryMap = [
            'india'                    => 'Asia/Kolkata',
            'maldives'                 => 'Indian/Maldives',
            'uae'                      => 'Asia/Dubai',
            'united arab emirates'     => 'Asia/Dubai',
            'dubai'                    => 'Asia/Dubai',
            'singapore'                => 'Asia/Singapore',
            'qatar'                    => 'Asia/Qatar',
            'saudi arabia'             => 'Asia/Riyadh',
            'kuwait'                   => 'Asia/Kuwait',
            'oman'                     => 'Asia/Muscat',
            'bahrain'                  => 'Asia/Bahrain',
            'united kingdom'           => 'Europe/London',
            'uk'                       => 'Europe/London',
            'malaysia'                 => 'Asia/Kuala_Lumpur',
            'sri lanka'                => 'Asia/Colombo',
            'bangladesh'               => 'Asia/Dhaka',
            'pakistan'                 => 'Asia/Karachi',
            'australia'                => 'Australia/Sydney',
            'canada'                   => 'America/Toronto',
            'usa'                      => 'America/New_York',
            'united states'            => 'America/New_York',
        ];

        if (!empty($country) && isset($countryMap[$country])) {
            return $countryMap[$country];
        }

        // 4. Check if tz has embedded offset like GMT+5:00 or +05:00
        if (!empty($tz) && preg_match('/GMT\s*([+-]\d{1,2}(?::\d{2})?)/i', $tz, $m)) {
            $offset = $m[1];
            if (strpos($offset, ':') === false) {
                $offset .= ':00';
            }
            if ($offset === '+5:30' || $offset === '+05:30') return 'Asia/Kolkata';
            if ($offset === '+5:00' || $offset === '+05:00') return 'Indian/Maldives';
            if ($offset === '+4:00' || $offset === '+04:00') return 'Asia/Dubai';
        }

        // Default platform timezone (IST)
        return config('app.timezone', 'Asia/Kolkata');
    }

    /**
     * Get a human-friendly short abbreviation for display badges.
     */
    public static function getTimezoneAbbreviation(string $tz): string
    {
        $normalized = self::normalizeTimezone($tz);
        
        $abbrMap = [
            'Asia/Kolkata'     => 'IST (India)',
            'Indian/Maldives'  => 'MVT (Maldives)',
            'Asia/Dubai'       => 'GST (UAE)',
            'Asia/Singapore'   => 'SGT (Singapore)',
            'Europe/London'    => 'BST/GMT (UK)',
            'Asia/Dhaka'       => 'BST (Bangladesh)',
            'Asia/Karachi'     => 'PKT (Pakistan)',
            'UTC'              => 'UTC',
        ];

        if (isset($abbrMap[$normalized])) {
            return $abbrMap[$normalized];
        }

        try {
            $dt = Carbon::now(new \DateTimeZone($normalized));
            return $dt->format('T') ?: $normalized;
        } catch (\Throwable $e) {
            return $normalized;
        }
    }

    /**
     * Convert a weekly recurring schedule slot (Day + Start/End Time) from one timezone to another.
     *
     * @param string $day       e.g. "Monday"
     * @param string $startTime e.g. "10:00" or "10:00:00"
     * @param string $endTime   e.g. "11:00" or "11:00:00"
     * @param string|null $fromTz
     * @param string|null $toTz
     * @return array
     */
    public static function convertWeeklySlot(
        string $day,
        string $startTime,
        string $endTime,
        ?string $fromTz,
        ?string $toTz
    ): array {
        $from = self::normalizeTimezone($fromTz);
        $to   = self::normalizeTimezone($toTz);

        if (empty($startTime) || empty($endTime)) {
            if (strpos($startTime, '-') !== false) {
                [$startTime, $endTime] = array_map('trim', explode('-', $startTime, 2));
            } elseif (strpos($endTime, '-') !== false) {
                [$startTime, $endTime] = array_map('trim', explode('-', $endTime, 2));
            }
        }

        $cleanStart = substr(trim($startTime), 0, 5);
        $cleanEnd   = substr(trim($endTime), 0, 5);

        // If timezones are identical, no conversion needed
        if ($from === $to) {
            $dtStart = Carbon::createFromFormat('H:i', $cleanStart);
            $dtEnd   = Carbon::createFromFormat('H:i', $cleanEnd);

            return [
                'day'               => ucfirst(strtolower($day)),
                'start_time'        => $cleanStart,
                'end_time'          => $cleanEnd,
                'time_slot'         => "{$cleanStart} - {$cleanEnd}",
                'start_time_12'     => $dtStart ? $dtStart->format('h:i A') : $cleanStart,
                'end_time_12'       => $dtEnd ? $dtEnd->format('h:i A') : $cleanEnd,
                'day_shifted'       => false,
                'original_day'      => ucfirst(strtolower($day)),
                'original_slot'     => "{$cleanStart} - {$cleanEnd}",
                'from_timezone'     => $from,
                'to_timezone'       => $to,
                'from_abbr'         => self::getTimezoneAbbreviation($from),
                'to_abbr'           => self::getTimezoneAbbreviation($to),
            ];
        }

        try {
            // Anchor to a specific upcoming occurrence of $day to reliably convert timezone & handle day shifting
            $validDay = ucfirst(strtolower($day));
            $baseStartStr = "next {$validDay} {$cleanStart}";
            $startDt = Carbon::parse($baseStartStr, $from)->setTimezone($to);

            // Calculate duration to compute end time correctly (even if crossing midnight)
            $parsedStartInFrom = Carbon::parse($baseStartStr, $from);
            $baseEndStr   = "next {$validDay} {$cleanEnd}";
            $parsedEndInFrom = Carbon::parse($baseEndStr, $from);

            if ($parsedEndInFrom->lessThanOrEqualTo($parsedStartInFrom)) {
                // End time passed midnight in source timezone
                $parsedEndInFrom->addDay();
            }

            $diffMinutes = $parsedEndInFrom->diffInMinutes($parsedStartInFrom);
            $endDt = (clone $startDt)->addMinutes($diffMinutes);

            $targetDay   = $startDt->format('l');
            $targetStart = $startDt->format('H:i');
            $targetEnd   = $endDt->format('H:i');

            return [
                'day'               => $targetDay,
                'start_time'        => $targetStart,
                'end_time'          => $targetEnd,
                'time_slot'         => "{$targetStart} - {$targetEnd}",
                'start_time_12'     => $startDt->format('h:i A'),
                'end_time_12'       => $endDt->format('h:i A'),
                'day_shifted'       => (strtolower($targetDay) !== strtolower($validDay)),
                'original_day'      => $validDay,
                'original_slot'     => "{$cleanStart} - {$cleanEnd}",
                'from_timezone'     => $from,
                'to_timezone'       => $to,
                'from_abbr'         => self::getTimezoneAbbreviation($from),
                'to_abbr'           => self::getTimezoneAbbreviation($to),
            ];
        } catch (\Throwable $e) {
            // Fallback gracefully on parsing error
            return [
                'day'               => ucfirst(strtolower($day)),
                'start_time'        => $cleanStart,
                'end_time'          => $cleanEnd,
                'time_slot'         => "{$cleanStart} - {$cleanEnd}",
                'start_time_12'     => $cleanStart,
                'end_time_12'       => $cleanEnd,
                'day_shifted'       => false,
                'original_day'      => ucfirst(strtolower($day)),
                'original_slot'     => "{$cleanStart} - {$cleanEnd}",
                'from_timezone'     => $from,
                'to_timezone'       => $to,
                'from_abbr'         => self::getTimezoneAbbreviation($from),
                'to_abbr'           => self::getTimezoneAbbreviation($to),
            ];
        }
    }

    /**
     * Convert an array of schedule items (e.g. from Batch or TuitionSubject)
     * to a target timezone.
     */
    public static function convertSchedulesList(array $schedules, ?string $fromTz, ?string $toTz): array
    {
        $converted = [];
        foreach ($schedules as $sched) {
            $day  = $sched['day'] ?? '';
            $slot = $sched['time_slot'] ?? '';
            $st   = $sched['start_time'] ?? '';
            $et   = $sched['end_time'] ?? '';

            if (empty($st) || empty($et)) {
                if (strpos($slot, '-') !== false) {
                    [$st, $et] = array_map('trim', explode('-', $slot, 2));
                }
            }

            if ($day && $st && $et) {
                $converted[] = self::convertWeeklySlot($day, $st, $et, $fromTz, $toTz);
            }
        }
        return $converted;
    }

    /**
     * Format schedule string formatted specifically for a given target timezone.
     */
    public static function formatScheduleString(array $schedules, ?string $fromTz, ?string $toTz): string
    {
        if (empty($schedules)) {
            return 'Schedule not set';
        }

        $convertedList = self::convertSchedulesList($schedules, $fromTz, $toTz);
        if (empty($convertedList)) {
            return 'Schedule not set';
        }

        $parts = [];
        foreach ($convertedList as $c) {
            $parts[] = "{$c['day']} ({$c['time_slot']})";
        }

        return implode(' • ', $parts);
    }
}
