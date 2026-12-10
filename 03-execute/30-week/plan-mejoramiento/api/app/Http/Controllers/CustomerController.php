<?php

namespace App\Http\Controllers;

use App\Application\CustomerUseCase;
use App\Support\JsonData;
use Illuminate\Http\Request;

final class CustomerController extends BaseController
{
    public function __construct(private CustomerUseCase $customers) {}

    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => 'sometimes|string|max:200',
        ]);

        [$page, $size] = JsonData::pagination($request);

        return response()->json(
            $this->customers->search($data['q'] ?? null, $page, $size)
        );
    }

    public function show(string $id)
    {
        return response()->json(
            $this->customers->find($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:200',
            'document_number' => 'required|string|max:30',
        ]);

        return response()->json(
            $this->customers->create($data),
            201
        );
    }
}
