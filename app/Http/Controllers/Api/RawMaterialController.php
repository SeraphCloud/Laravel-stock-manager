<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RawMaterial;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    public function index()
    {
        $rawMaterials = RawMaterial::with('category', 'supplier')
            ->when(request('category_id'), fn($q, $id) => $q->where('category_id', $id))
            ->when(request('supplier_id'), fn($q, $id) => $q->where('supplier_id', $id))
            ->when(request('low_stock'), fn($q) => $q->lowStock())
            ->when(request('active'), fn($q) => $q->active())
            ->when(request('search'), function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->paginate(request('per_page', 20));

        return response()->json($rawMaterials);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:10',
            'current_quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'min_stock_level' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'is_active' => 'boolean',
        ]);

        $rawMaterial = RawMaterial::create($data);

        return response()->json($rawMaterial, 201);
    }

    public function show(RawMaterial $rawMaterial)
    {
        return response()->json($rawMaterial->load(['category', 'supplier', 'products', 'stockMovements']));
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'sometimes|required|string|max:10',
            'stock_quantity' => 'sometimes|required|numeric|min:0',
            'unit_cost' => 'sometimes|required|numeric|min:0',
            'min_stock_level' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'is_active' => 'boolean',
        ]);

        $rawMaterial->update($data);

        return response()->json($rawMaterial);
    }

    public function destroy(RawMaterial $rawMaterial)
    {
        // Check if raw material has related records
        if ($rawMaterial->purchaseOrderItems()->count() > 0 || $rawMaterial->products()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete raw material with related orders or products'
            ], 422);
        }

        $rawMaterial->delete();

        return response()->json(null, 204);
    }

    public function lowStock()
    {
        $rawMaterials = RawMaterial::lowStock()->with('category', 'supplier')->get();

        return response()->json($rawMaterials);
    }
}
