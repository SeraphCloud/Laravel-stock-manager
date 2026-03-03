<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $movements = StockMovement::with(['item', 'user'])
            ->when(request('type'), fn($q, $type) => $q->where('type', $type))
            ->when(request('item_type'), fn($q, $type) => $q->where('item_type', $type))
            ->when(request('item_id'), fn($q, $id) => $q->where('item_id', $id))
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 20));

        return response()->json($movements);
    }

    public function adjust(Request $request)
    {
        $data = $request->validate([
            'item_type' => 'required|in:product,raw_material',
            'item_id' => 'required|integer',
            'new_quantity' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        $model = $data['item_type'] === 'product'
            ? \App\Models\Product::findOrFail($data['item_id'])
            : \App\Models\RawMaterial::findOrFail($data['item_id']);

        $movement = $this->stockService->adjustStock(
            $model,
            $data['new_quantity'],
            $data['reason']
        );

        return response()->json([
            'message' => 'Stock adjusted successfully',
            'data' => $movement->load('item')
        ]);
    }

    public function getByItem($type, $id)
    {
        $model = $type === 'product'
            ? \App\Models\Product::findOrFail($id)
            : \App\Models\RawMaterial::findOrFail($id);

        $movements = StockMovement::forItem($model)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($movements);
    }
}
