<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'rawMaterials')
            ->when(request('category_id'), fn($q, $id) => $q->where('category_id', $id))
            ->when(request('low_stock'), fn($q) => $q->lowStock())
            ->when(request('active'), fn($q) => $q->active())
            ->when(request('search'), function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })
            ->paginate(request('per_page', 20));

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:100|unique:products',
            'unit' => 'required|string|max:10',
            'current_quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'minimum_stock' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        $product = Product::create($data);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load(['category', 'rawMaterials', 'stockMovements']));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,
            'unit' => 'sometimes|required|string|max:10',
            'current_quantity' => 'sometimes|required|numeric|min:0',
            'unit_cost' => 'sometimes|required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'minimum_stock' => 'nullable|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'is_active' => 'boolean',
        ]);

        $product->update($data);

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        // Check if product has related records
        if ($product->saleOrderItems()->count() > 0 || $product->productionOrders()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete product with related orders'
            ], 422);
        }

        $product->delete();

        return response()->json(null, 204);
    }

    // Recipe/BOM methods
    public function getRecipe(Product $product)
    {
        return response()->json($product->rawMaterials()->withPivot(['quantity_required', 'waste_percentage'])->get());
    }

    public function addRecipeItem(Request $request, Product $product)
    {
        $data = $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'quantity_required' => 'required|numeric|min:0.0001',
            'waste_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $product->rawMaterials()->syncWithoutDetaching([
            $data['raw_material_id'] => [
                'quantity_required' => $data['quantity_required'],
                'waste_percentage' => $data['waste_percentage'] ?? 0,
            ]
        ]);

        return response()->json([
            'message' => 'Recipe item added successfully',
            'data' => $product->rawMaterials()->withPivot(['quantity_required', 'waste_percentage'])->get()
        ]);
    }

    public function removeRecipeItem(Product $product, $rawMaterialId)
    {
        $product->rawMaterials()->detach($rawMaterialId);

        return response()->json([
            'message' => 'Recipe item removed successfully'
        ]);
    }

    public function lowStock()
    {
        $products = Product::lowStock()->with('category')->get();

        return response()->json($products);
    }
}
