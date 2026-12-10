<?php

namespace App\Adapters;

use App\Exceptions\ApiException;
use App\Ports\CustomerPort;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class DatabaseCustomerAdapter implements CustomerPort
{
    public function search(?string $term, int $page, int $size): array
    {
        $query = DB::table('customers');

        if (!empty($term)) {
            $pattern = '%' . $term . '%';

            $query->where(fn ($search) => $search
                ->where('full_name', 'ilike', $pattern)
                ->orWhere('document_number', 'ilike', $pattern));
        }

        $result = $query->orderBy('full_name')->orderBy('id')
            ->paginate($size, ['*'], 'page', $page);

        return [
            'items' => $result->items(),
            'page' => $page,
            'size' => $size,
            'total' => $result->total(),
        ];
    }

    public function find(string $id): array
    {
        $row = DB::table('customers')->where('id', $id)->first();

        if (!$row) {
            throw new ApiException('NOT_FOUND', 'Cliente no encontrado.', 404);
        }

        $active = DB::table('rental_items')
            ->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
            ->where('rentals.customer_id', $id)
            ->whereNull('rental_items.returned_at')
            ->count();

        return [
            'id' => $row->id,
            'full_name' => $row->full_name,
            'document_number' => $row->document_number,
            'active_rentals' => $active,
        ];
    }

    public function create(array $data): array
    {
        if (DB::table('customers')->where('document_number', $data['document_number'])->exists()) {
            throw new ApiException('DOCUMENT_TAKEN', 'El documento ya está registrado.', 409);
        }

        $customer = [
            'id' => (string) Str::uuid(),
            'full_name' => $data['full_name'],
            'document_number' => $data['document_number'],
        ];

        try {
            DB::table('customers')->insert($customer);
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                throw new ApiException('DOCUMENT_TAKEN', 'El documento ya está registrado.', 409);
            }

            throw $e;
        }

        return $customer;
    }
}
