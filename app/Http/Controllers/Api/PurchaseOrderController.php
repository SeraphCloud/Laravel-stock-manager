<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $orders = PurchaseOrder::with(['supplier', 'user', 'items.rawMaterial'])
            ->when(request('status'), fn($q, $status) => $q->where('status', $status))
            ->when(request('supplier_id'), fn($q, $id) => $q->where('supplier_id', $id))
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 20));

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'expected_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {
            $order = PurchaseOrder::create([
                'supplier_id' => $data['supplier_id'],
                'user_id' => Auth::id(),
                'expected_date' => $data['expected_date'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            $order->calculateTotal();

            return response()->json($order->load('items.rawMaterial'), 201);
        });
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        return response()->json($purchaseOrder->load(['supplier', 'user', 'items.rawMaterial']));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canApprove()) {
            return response()->json(['message' => 'Order cannot be edited'], 422);
        }

        $data = $request->validate([
            'supplier_id' => 'sometimes|required|exists:suppliers,id',
            'expected_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'items' => 'sometimes|array|min:1',
            'items.*.id' => 'nullable|exists:purchase_order_items,id',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($purchaseOrder, $data) {
            $purchaseOrder->update([
                'supplier_id' => $data['supplier_id'] ?? $purchaseOrder->supplier_id,
                'expected_date' => $data['expected_date'] ?? $purchaseOrder->expected_date,
                'notes' => $data['notes'] ?? $purchaseOrder->notes,
            ]);

            if (isset($data['items'])) {
                // Delete existing items and create new ones
                $purchaseOrder->items()->delete();

                foreach ($data['items'] as $item) {
                    $purchaseOrder->items()->create([
                        'raw_material_id' => $item['raw_material_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                    ]);
                }
            }

            $purchaseOrder->calculateTotal();

            return response()->json($purchaseOrder->load('items.rawMaterial'));
        });
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['draft', 'cancelled'])) {
            return response()->json(['message' => 'Cannot delete this order'], 422);
        }

        $purchaseOrder->delete();

        return response()->json(null, 204);
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canApprove()) {
            return response()->json(['message' => 'Order cannot be approved'], 422);
        }

        $purchaseOrder->approve();

        return response()->json([
            'message' => 'Order approved successfully',
            'data' => $purchaseOrder->fresh()
        ]);
    }

    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canReceive()) {
            return response()->json(['message' => 'Order cannot be received'], 422);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:purchase_order_items,id',
            'items.*.quantity_received' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request, $purchaseOrder) {
            $allReceived = true;

            foreach ($request->items as $itemData) {
                $item = $purchaseOrder->items()->find($itemData['item_id']);

                if ($item) {
                    $newReceived = $item->quantity_received + $itemData['quantity_received'];
                    $item->update(['quantity_received' => $newReceived]);

                    // Add to stock
                    $this->stockService->addStock(
                        $item->rawMaterial,
                        $itemData['quantity_received'],
                        'Purchase order receipt: ' . $purchaseOrder->order_number,
                        $purchaseOrder
                    );

                    // Update average cost
                    $newAvgCost = $this->stockService->calculateAverageCost(
                        $item->rawMaterial,
                        $itemData['quantity_received'],
                        $item->unit_price
                    );
                    $item->rawMaterial->update(['unit_cost' => $newAvgCost]);

                    if ($newReceived < $item->quantity) {
                        $allReceived = false;
                    }
                }
            }

            $purchaseOrder->update([
                'status' => $allReceived ? 'received' : 'partially_received',
                'received_date' => now(),
            ]);

            return response()->json([
                'message' => 'Receipt processed successfully',
                'data' => $purchaseOrder->fresh()->load('items')
            ]);
        });
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canCancel()) {
            return response()->json(['message' => 'Order cannot be cancelled'], 422);
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Order cancelled successfully',
            'data' => $purchaseOrder->fresh()
        ]);
    }
}
