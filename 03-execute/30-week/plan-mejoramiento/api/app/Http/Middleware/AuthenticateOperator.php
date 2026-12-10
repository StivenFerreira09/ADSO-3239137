<?php

namespace App\Http\Middleware;

use App\Application\AuthUseCase;
use Closure;

final class AuthenticateOperator
{
    public function __construct(private AuthUseCase $auth) {}

    public function handle($request, Closure $next)
    {
        $operator = $this->auth->authenticate(
            $request->bearerToken()
        );

        $request->attributes->set(
            'operator',
            (object) $operator
        );

        return $next($request);
    }
}
