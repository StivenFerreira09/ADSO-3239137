<?php

namespace App\Adapters;

use App\Exceptions\ApiException;
use App\Ports\OperatorPort;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class DatabaseOperatorAdapter implements OperatorPort
{
    public function findByUsername(string $username): ?array
    {
        $row = DB::table('operators')
            ->where('username', $username)
            ->first();

        return $row ? (array) $row : null;
    }

    // Exclude password hashes when resolving authenticated operators.
    public function findById(string $id): ?array
    {
        $row = DB::table('operators')
            ->where('id', $id)
            ->first(['id', 'username', 'role']);

        return $row ? (array) $row : null;
    }

    public function createAdvisor(string $username, string $passwordHash): array
    {
        if (DB::table('operators')->where('username', $username)->exists()) {
            throw new ApiException(
                'USERNAME_TAKEN',
                'El usuario ya existe.',
                409
            );
        }

        $operator = [
            'id' => (string) Str::uuid(),
            'username' => $username,
            'role' => 'advisor',
        ];

        try {
            DB::table('operators')->insert(
                $operator + ['password_hash' => $passwordHash]
            );
        } catch (QueryException $error) {
            if ((string) $error->getCode() === '23505') {
                throw new ApiException(
                    'USERNAME_TAKEN',
                    'El usuario ya existe.',
                    409
                );
            }

            throw $error;
        }

        return $operator;
    }
}
