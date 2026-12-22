<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Validation rules shared by store and update.
     */
    private function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    // GET /api/items -> 200 {"data": [...]}
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::orderBy('id')->get()], 200);
    }

    // POST /api/items -> 201 created | 422 validation error
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());
        $item = Item::create($validated);

        return response()->json(['data' => $item->fresh()], 201);
    }

    // GET /api/items/{id} -> 200 item | 404
    public function show(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);

        return response()->json(['data' => $item], 200);
    }

    // PUT /api/items/{id} -> 200 updated | 404 | 422
    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::findOrFail($id);           // 404 before validating
        $validated = $request->validate($this->rules());
        $item->update($validated);

        return response()->json(['data' => $item->fresh()], 200);
    }

    // DELETE /api/items/{id} -> 200 | 404
    public function destroy(string $id): JsonResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item deleted.'], 200);
    }
}
