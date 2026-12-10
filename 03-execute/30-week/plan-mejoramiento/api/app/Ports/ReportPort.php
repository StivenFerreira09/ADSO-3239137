<?php

namespace App\Ports;

interface ReportPort
{
    public function mostRented(string $from, string $to): array;
}
