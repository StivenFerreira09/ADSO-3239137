<?php

namespace App\Application;

use App\Domain\OperatorRules;
use App\Exceptions\ApiException;
use App\Ports\OperatorPort;
use App\Support\JwtToken;

final class AuthUseCase
{
    public function __construct(private OperatorPort $store) {}

    public function login(array $credentials): array
    {
        $username = OperatorRules::username(
            $credentials['username']
        );

        $operator = $this->store->findByUsername($username);

        if (
            !$operator ||
            !password_verify(
                $credentials['password'],
                $operator['password_hash']
            )
        ) {
            throw new ApiException(
                'INVALID_CREDENTIALS',
                'Credenciales inválidas.',
                401
            );
        }

        return [
            'access_token' => JwtToken::issue(
                $operator['id'],
                $operator['role']
            ),
            'token_type' => 'Bearer',
            'expires_in' => 28800,
            'role' => $operator['role'],
        ];
    }

    public function authenticate(?string $token): array
    {
        if (!$token) {
            throw new ApiException(
                'INVALID_CREDENTIALS',
                'Debe iniciar sesión.',
                401
            );
        }

        $data = JwtToken::verify($token);

        // Recheck the current operator record instead of trusting JWT claims alone.
        $operator = $this->store->findById($data['sub']);

        if (!$operator || $operator['role'] !== $data['role']) {
            throw new ApiException(
                'INVALID_CREDENTIALS',
                'Token inválido o vencido.',
                401
            );
        }

        return [
            'id' => $operator['id'],
            'username' => $operator['username'],
            'role' => $operator['role'],
        ];
    }
}
