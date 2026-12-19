<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::orderBy('id')->get();
        return response()->json(['data' => $items], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        if (!isset($data['stock'])) {
            $data['stock'] = 0;
        }

        $item = Item::create($data);
        return response()->json(['data' => $item], 201);
    }

    public function show(string $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['error' => 'not found'], 404);
        }
        return response()->json(['data' => $item]);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::find($id);
        if ($item == null) {
            return response()->json(['error' => 'not found'], 404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $item->update($data);
        return response()->json(['data' => $item], 200);
    }

    public function destroy(string $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['error' => 'not found'], 404);
        }
        $item->delete();
        return response()->json(['deleted' => true]);
    }
}
