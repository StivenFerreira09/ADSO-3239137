<?php

namespace App\Http\Controllers;

use App\Application\AuthUseCase;
use Illuminate\Http\Request;

final class AuthController extends BaseController
{
    public function __construct(private AuthUseCase $auth) {}

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        return response()->json(
            $this->auth->login($data)
        );
    }
}
