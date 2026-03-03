<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Services\ProductionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductionOrderController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    public function index()
    {
        $orders = ProductionOrder::with(['product', 'user', 'materials.rawMaterial'])
            ->when(request('status'), fn($q, $status) => $q->where('status', $status))
            ->when(request('product_id'), fn($q, $id) => $q->where('product_id', $id))
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 20));

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_planned' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $order = ProductionOrder::create([
            'product_id' => $data['product_id'],
            'user_id' => Auth::id(),
            'quantity_planned' => $data['quantity_planned'],
            'notes' => $data['notes'] ?? null,
            'status' => 'draft',
        ]);

        return response()->json($order->load('product'), 201);
    }

    public function show(ProductionOrder $productionOrder)
    {
        return response()->json($productionOrder->load(['product', 'user', 'materials.rawMaterial']));
    }

    public function update(Request $request, ProductionOrder $productionOrder)
    {
        if ($productionOrder->status !== 'draft') {
            return response()->json(['message' => 'Only draft orders can be edited'], 422);
        }

        $data = $request->validate([
            'product_id' => 'sometimes|required|exists:products,id',
            'quantity_planned' => 'sometimes|required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $productionOrder->update($data);

        return response()->json($productionOrder->load('product'));
    }

    public function destroy(ProductionOrder $productionOrder)
    {
        if (!in_array($productionOrder->status, ['draft', 'cancelled'])) {
            return response()->json(['message' => 'Cannot delete this order'], 422);
        }

        $productionOrder->delete();

        return response()->json(null, 204);
    }

    public function start(ProductionOrder $productionOrder)
    {
        try {
            $this->productionService->startProduction($productionOrder);

            return response()->json([
                'message' => 'Production started successfully',
                'data' => $productionOrder->fresh()->load('materials')
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function complete(Request $request, ProductionOrder $productionOrder)
    {
        $data = $request->validate([
            'quantity_produced' => 'required|numeric|min:0',
            'waste_data' => 'nullable|array',
            'waste_data.*' => 'numeric|min:0',
        ]);

        try {
            $this->productionService->completeProduction(
                $productionOrder,
                $data['quantity_produced'],
                $data['waste_data'] ?? []
            );

            return response()->json([
                'message' => 'Production completed successfully',
                'data' => $productionOrder->fresh()->load('materials')
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function cancel(ProductionOrder $productionOrder)
    {
        try {
            $this->productionService->cancelProduction($productionOrder);

            return response()->json([
                'message' => 'Production cancelled successfully',
                'data' => $productionOrder->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
