<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'children')
            ->when(request('type'), fn($q, $type) => $q->where('type', $type))
            ->when(request('active'), fn($q) => $q->active())
            ->paginate(request('per_page', 20));

        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:product,raw_material,both',
            'is_active' => 'boolean',
        ]);

        $category = Category::create($data);

        return response()->json($category, 201);
    }

    public function show(Category $category)
    {
        return response()->json($category->load('parent', 'children', 'products', 'rawMaterials'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'type' => 'sometimes|required|in:product,raw_material,both',
            'is_active' => 'boolean',
        ]);

        $category->update($data);

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        // Check if category has products or raw materials
        if ($category->products()->count() > 0 || $category->rawMaterials()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with associated products or raw materials'
            ], 422);
        }

        $category->delete();

        return response()->json(null, 204);
    }
}
