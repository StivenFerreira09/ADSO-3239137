<?php

namespace App\Adapters;

use App\Ports\ReportPort;
use Illuminate\Support\Facades\DB;

final class DatabaseReportAdapter implements ReportPort
{
    public function mostRented(string $from, string $to): array
    {
        // Aggregate historical rental snapshots instead of current catalogue names.
        return DB::table('rental_items')
            ->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
            ->whereDate('rentals.rented_at', '>=', $from)
            ->whereDate('rentals.rented_at', '<=', $to)
            ->select('rental_items.costume_id', 'rental_items.costume_name', 'rental_items.category_name')
            ->selectRaw('COUNT(*) as times_rented')
            ->groupBy('rental_items.costume_id', 'rental_items.costume_name', 'rental_items.category_name')
            ->orderByDesc('times_rented')
            ->orderBy('rental_items.costume_name')
            ->get()
            ->all();
    }
}
