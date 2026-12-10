<?php

namespace App\Ports;

interface CostumePort
{
    public function categories(): array;
    public function search(array $filters, int $page, int $size): array;
    public function find(string $id): array;
    public function create(array $data): array;
    public function update(string $id, array $data): array;
    public function withdraw(string $id): void;
    public function putCover(string $id, string $mime, string $contents): array;
    public function cover(string $id): array;
    public function deleteCover(string $id): void;
}
