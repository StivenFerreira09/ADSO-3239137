<?php

namespace App\Http\Controllers;

use App\Application\ReportUseCase;
use Illuminate\Http\Request;

final class ReportController extends BaseController
{
    public function __construct(private ReportUseCase $reports) {}

    public function mostRented(Request $request)
    {
        $this->admin($request);

        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d',
        ]);

        return response()->json(
            $this->reports->mostRented($data['from'], $data['to'])
        );
    }
}
