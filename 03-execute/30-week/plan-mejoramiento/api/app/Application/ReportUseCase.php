<?php

namespace App\Application;

use App\Domain\DateRange;
use App\Exceptions\ApiException;
use App\Ports\ReportPort;
use InvalidArgumentException;

final class ReportUseCase
{
    public function __construct(private ReportPort $store) {}

    public function mostRented(string $from, string $to): array
    {
        try {
            DateRange::validate($from, $to);
        } catch (InvalidArgumentException $error) {
            throw new ApiException('INVALID_DATE_RANGE', $error->getMessage(), 422);
        }

        return [
            'from' => $from,
            'to' => $to,
            'rows' => $this->store->mostRented($from, $to),
        ];
    }
}
