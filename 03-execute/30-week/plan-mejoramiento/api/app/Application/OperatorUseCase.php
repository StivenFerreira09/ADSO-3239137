<?php

namespace App\Application;

use App\Domain\OperatorRules;
use App\Exceptions\ApiException;
use App\Ports\OperatorPort;

final class OperatorUseCase
{
    public function __construct(private OperatorPort $store) {}

    public function createAdvisor(array $data): array
    {
        $username = OperatorRules::username($data['username']);

        if (!$username) {
            throw new ApiException(
                'VALIDATION_ERROR',
                'El nombre es obligatorio.',
                422
            );
        }

        try {
            OperatorRules::role($data['role']);
        } catch (\InvalidArgumentException $error) {
            throw new ApiException(
                'VALIDATION_ERROR',
                $error->getMessage(),
                422
            );
        }

        $passwordHash = password_hash(
            $data['password'],
            PASSWORD_ARGON2ID
        );

        return $this->store->createAdvisor(
            $username,
            $passwordHash
        );
    }
}
