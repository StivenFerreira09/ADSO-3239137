<?php

namespace App\Ports;

interface CustomerPort
{
    public function search(?string $term, int $page, int $size): array;
    public function find(string $id): array;
    public function create(array $data): array;
}
