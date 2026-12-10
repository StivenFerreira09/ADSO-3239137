<?php

namespace App\Ports;

interface OperatorPort
{
    public function findByUsername(string $username): ?array;

    public function findById(string $id): ?array;

    public function createAdvisor(string $username, string $passwordHash): array;
}
