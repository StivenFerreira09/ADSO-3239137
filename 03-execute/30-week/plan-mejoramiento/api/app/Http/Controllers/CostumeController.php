<?php

namespace App\Http\Controllers;

use App\Application\CostumeUseCase;
use App\Support\JsonData;
use Illuminate\Http\Request;

final class CostumeController extends BaseController
{
    public function __construct(private CostumeUseCase $costumes) {}

    public function categories()
    {
        return response()->json($this->costumes->categories());
    }

    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'sometimes|string|max:250', 'category_id' => 'sometimes|uuid']);
        [$page, $size] = JsonData::pagination($request);
        return response()->json($this->costumes->search($data, $page, $size));
    }

    public function show(string $id)
    {
        return response()->json($this->costumes->find($id));
    }

    public function store(Request $request)
    {
        $this->admin($request);
        $data = $request->validate([
            'name' => 'required|string|max:250',
            'designer' => 'required|string|max:200',
            'reference' => 'required|string|max:50',
            'category_id' => 'required|uuid|exists:categories,id',
            'total_units' => 'required|integer|min:1',
        ]);
        return response()->json($this->costumes->create($data), 201);
    }

    public function update(Request $request, string $id)
    {
        $this->admin($request);
        $data = $request->validate([
            'name' => 'required|string|max:250',
            'designer' => 'required|string|max:200',
            'category_id' => 'required|uuid|exists:categories,id',
            'total_units' => 'required|integer|min:1',
        ]);
        return response()->json($this->costumes->update($id, $data));
    }

    public function destroy(Request $request, string $id)
    {
        $this->admin($request);
        $this->costumes->withdraw($id);
        return response()->noContent();
    }

    public function putCover(Request $request, string $id)
    {
        $this->admin($request);
        $this->costumes->find($id);
        $data = $request->validate(['file' => 'required|file|mimes:jpg,jpeg,png|max:2048']);
        $file = $data['file'];
        $mime = (string) $file->getMimeType();
        $this->costumes->validateCoverMime($mime);
        return response()->json($this->costumes->putCover($id, $mime, file_get_contents($file->getRealPath())));
    }

    public function cover(string $id)
    {
        $cover = $this->costumes->cover($id);
        return response($cover['contents'])->header('Content-Type', $cover['type'])
            ->header('Cache-Control', 'private, max-age=3600');
    }

    public function deleteCover(Request $request, string $id)
    {
        $this->admin($request);
        $this->costumes->deleteCover($id);
        return response()->noContent();
    }
}
