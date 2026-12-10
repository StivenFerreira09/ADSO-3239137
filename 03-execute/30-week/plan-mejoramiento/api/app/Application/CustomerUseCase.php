<?php

namespace App\Application;

use App\Ports\CustomerPort;

final class CustomerUseCase
{
    public function __construct(private CustomerPort $store) {}

    public function search(?string $term, int $page, int $size): array
    {
        return $this->store->search($term, $page, $size);
    }

    public function find(string $id): array
    {
        return $this->store->find($id);
    }

    public function create(array $data): array
    {
        return $this->store->create([
            'full_name' => trim($data['full_name']),
            'document_number' => trim($data['document_number']),
        ]);
    }
}
