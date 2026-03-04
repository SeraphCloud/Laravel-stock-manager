<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StockMovementController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', StockMovement::class);

        $movements = StockMovement::with(['stockable'])
            ->latest()
            ->paginate(15);

        return Inertia::render('StockMovements/Index', [
            'movements' => $movements,
        ]);
    }

    public function create()
    {
        $this->authorize('create', StockMovement::class);

        return Inertia::render('StockMovements/Create', [
            'products' => Product::select('id', 'name', 'sku')->get(),
            'rawMaterials' => RawMaterial::select('id', 'name', 'sku')->get(),
        ]);
    }

    public function store(StoreStockMovementRequest $request)
    {
        $this->authorize('create', StockMovement::class);

        $validated = $request->validated();

        // Determine stockable type
        if ($validated['product_id']) {
            $validated['stockable_type'] = Product::class;
            $validated['stockable_id'] = $validated['product_id'];
        } elseif ($validated['raw_material_id']) {
            $validated['stockable_type'] = RawMaterial::class;
            $validated['stockable_id'] = $validated['raw_material_id'];
        }

        unset($validated['product_id'], $validated['raw_material_id']);

        StockMovement::create($validated);

        return redirect()->route('stock-movements.index')
            ->with('success', 'Movimentação registrada com sucesso!');
    }

    public function show(StockMovement $stockMovement)
    {
        $this->authorize('view', $stockMovement);

        $stockMovement->load('stockable');

        return Inertia::render('StockMovements/Show', [
            'movement' => $stockMovement,
        ]);
    }
}
