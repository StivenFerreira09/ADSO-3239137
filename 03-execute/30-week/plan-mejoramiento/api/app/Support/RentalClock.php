<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use RuntimeException;

final class RentalClock
{
    public static function now(): CarbonImmutable
    {
        $now = CarbonImmutable::now('UTC');

        // Production must always use the real UTC clock.
        if (!in_array(config('app.env'), ['local', 'testing'], true)) {
            return $now;
        }

        $offset = filter_var(
            config('rental.clock_offset_days', 0),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => -30, 'max_range' => 0]]
        );

        if ($offset === false) {
            throw new RuntimeException(
                'Rental clock offset must be an integer between -30 and 0.'
            );
        }

        return $now->addDays($offset);
    }
}
