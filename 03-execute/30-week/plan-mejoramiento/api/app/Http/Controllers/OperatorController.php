<?php

namespace App\Http\Controllers;

use App\Application\OperatorUseCase;
use Illuminate\Http\Request;

final class OperatorController extends BaseController
{
    public function __construct(private OperatorUseCase $operators) {}

    public function store(Request $request)
    {
        $this->admin($request);

        $data = $request->validate([
            'username' => 'required|string|max:120',
            'password' => 'required|string|min:12',
            'role' => 'required|string|in:advisor',
        ]);

        return response()->json(
            $this->operators->createAdvisor($data),
            201
        );
    }
}
