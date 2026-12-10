<?php

namespace App\Application;

use App\Domain\Reference;
use App\Exceptions\ApiException;
use App\Ports\CostumePort;
use InvalidArgumentException;

final class CostumeUseCase
{
    public function __construct(private CostumePort $store) {}

    public function categories(): array
    {
        return $this->store->categories();
    }

    public function search(array $filters, int $page, int $size): array
    {
        return $this->store->search($filters, $page, $size);
    }

    public function find(string $id): array
    {
        return $this->store->find($id);
    }

    public function create(array $data): array
    {
        try {
            $data['reference'] = Reference::normalize($data['reference']);
        } catch (InvalidArgumentException $e) {
            throw new ApiException('VALIDATION_ERROR', $e->getMessage(), 422);
        }
        return $this->store->create($data);
    }

    public function update(string $id, array $data): array
    {
        return $this->store->update($id, $data);
    }

    public function withdraw(string $id): void
    {
        $this->store->withdraw($id);
    }

    public function validateCoverMime(string $mime): void
    {
        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
            throw new ApiException('VALIDATION_ERROR', 'Solo se permiten imágenes JPG o PNG.', 422);
        }
    }

    public function putCover(string $id, string $mime, string $contents): array
    {
        $this->validateCoverMime($mime);
        return $this->store->putCover($id, $mime, $contents);
    }

    public function cover(string $id): array
    {
        return $this->store->cover($id);
    }

    public function deleteCover(string $id): void
    {
        $this->store->deleteCover($id);
    }
}
