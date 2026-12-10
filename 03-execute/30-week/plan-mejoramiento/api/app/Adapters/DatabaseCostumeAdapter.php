<?php

namespace App\Adapters;

use App\Domain\CostumeRules;
use App\Exceptions\ApiException;
use App\Ports\CostumePort;
use App\Support\Presenters;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

final class DatabaseCostumeAdapter implements CostumePort
{
    private function query()
    {
        return DB::table('costumes')
            ->join('categories', 'categories.id', '=', 'costumes.category_id')
            ->whereNull('costumes.deleted_at')
            ->select('costumes.*', 'categories.name as category_name');
    }

    private function findRow(string $id)
    {
        $row = $this->query()->where('costumes.id', $id)->first();
        if (!$row) {
            throw new ApiException('NOT_FOUND', 'Traje no encontrado.', 404);
        }
        return $row;
    }

    public function categories(): array
    {
        return DB::table('categories')->orderBy('name')->get()->all();
    }

    public function search(array $filters, int $page, int $size): array
    {
        $query = $this->query();
        if (!empty($filters['q'])) {
            $term = '%' . $filters['q'] . '%';
            $query->where(fn ($s) => $s->where('costumes.name', 'ilike', $term)
                ->orWhere('costumes.designer', 'ilike', $term));
        }
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        $result = $query->orderBy('costumes.name')->orderBy('costumes.id')
            ->paginate($size, ['*'], 'page', $page);
        return [
            'items' => array_map(fn ($row) => Presenters::costume($row), $result->items()),
            'page' => $page,
            'size' => $size,
            'total' => $result->total(),
        ];
    }

    public function find(string $id): array
    {
        return Presenters::costume($this->findRow($id));
    }

    public function create(array $data): array
    {
        $reference = $data['reference'];
        if (DB::table('costumes')->where('reference', $reference)->whereNull('deleted_at')->exists()) {
            throw new ApiException('REFERENCE_TAKEN', 'La referencia ya existe.', 409);
        }
        $id = (string) Str::uuid();
        try {
            DB::table('costumes')->insert([
                'id' => $id,
                'name' => trim($data['name']),
                'designer' => trim($data['designer']),
                'reference' => $reference,
                'category_id' => $data['category_id'],
                'total_units' => $data['total_units'],
                'available_units' => $data['total_units'],
                'cover_key' => null,
                'deleted_at' => null,
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                throw new ApiException('REFERENCE_TAKEN', 'La referencia ya existe.', 409);
            }
            throw $e;
        }
        return $this->find($id);
    }

    public function update(string $id, array $data): array
    {
        DB::transaction(function () use ($id, $data) {
            $row = DB::table('costumes')->where('id', $id)->whereNull('deleted_at')->lockForUpdate()->first();
            if (!$row) {
                throw new ApiException('NOT_FOUND', 'Traje no encontrado.', 404);
            }
            try {
                // Preserve rented units when adjusting the total inventory.
                $available = CostumeRules::changeTotal($row->total_units, $row->available_units, $data['total_units']);
            } catch (InvalidArgumentException $e) {
                throw new ApiException('VALIDATION_ERROR', $e->getMessage(), 422);
            }
            DB::table('costumes')->where('id', $id)->update([
                'name' => trim($data['name']),
                'designer' => trim($data['designer']),
                'category_id' => $data['category_id'],
                'total_units' => $data['total_units'],
                'available_units' => $available,
            ]);
        });
        return $this->find($id);
    }

    public function withdraw(string $id): void
    {
        DB::transaction(function () use ($id) {
            $row = DB::table('costumes')->where('id', $id)->whereNull('deleted_at')->lockForUpdate()->first();
            if (!$row) {
                throw new ApiException('NOT_FOUND', 'Traje no encontrado.', 404);
            }
            if (DB::table('rental_items')->where('costume_id', $id)->whereNull('returned_at')->exists()) {
                throw new ApiException('COSTUME_HAS_OPEN_RENTALS', 'No puede retirar un traje con alquileres abiertos.', 409);
            }
            DB::table('costumes')->where('id', $id)->update(['deleted_at' => now('UTC')]);
        });
    }

    public function putCover(string $id, string $mime, string $contents): array
    {
        $key = (string) Str::uuid() . ($mime === 'image/png' ? '.png' : '.jpg');
        Storage::disk('local')->put('covers/' . $key, $contents);
        $old = DB::table('costumes')->where('id', $id)->value('cover_key');
        DB::table('costumes')->where('id', $id)->update(['cover_key' => $key]);
        if ($old) {
            Storage::disk('local')->delete('covers/' . $old);
        }
        return $this->find($id);
    }

    public function cover(string $id): array
    {
        $row = $this->findRow($id);
        if (!$row->cover_key || !Storage::disk('local')->exists('covers/' . $row->cover_key)) {
            throw new ApiException('NOT_FOUND', 'Imagen no encontrada.', 404);
        }
        return [
            'type' => str_ends_with($row->cover_key, '.png') ? 'image/png' : 'image/jpeg',
            'contents' => Storage::disk('local')->get('covers/' . $row->cover_key),
        ];
    }

    public function deleteCover(string $id): void
    {
        $row = $this->findRow($id);
        DB::table('costumes')->where('id', $id)->update(['cover_key' => null]);
        if ($row->cover_key) {
            Storage::disk('local')->delete('covers/' . $row->cover_key);
        }
    }
}
