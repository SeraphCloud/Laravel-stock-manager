<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SaleOrder;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleOrderController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $orders = SaleOrder::with(['customer', 'user', 'items.product'])
            ->when(request('status'), fn($q, $status) => $q->where('status', $status))
            ->when(request('customer_id'), fn($q, $id) => $q->where('customer_id', $id))
            ->orderBy('created_at', 'desc')
            ->paginate(request('per_page', 20));

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {
            $order = SaleOrder::create([
                'customer_id' => $data['customer_id'],
                'user_id' => Auth::id(),
                'order_date' => $data['order_date'],
                'notes' => $data['notes'] ?? null,
                'status' => 'draft',
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            $order->calculateTotal();

            return response()->json($order->load('items.product'), 201);
        });
    }

    public function show(SaleOrder $saleOrder)
    {
        return response()->json($saleOrder->load(['customer', 'user', 'items.product']));
    }

    public function update(Request $request, SaleOrder $saleOrder)
    {
        if (!$saleOrder->canApprove()) {
            return response()->json(['message' => 'Order cannot be edited'], 422);
        }

        $data = $request->validate([
            'customer_id' => 'sometimes|required|exists:customers,id',
            'order_date' => 'sometimes|required|date',
            'notes' => 'nullable|string',
            'items' => 'sometimes|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($saleOrder, $data) {
            $saleOrder->update([
                'customer_id' => $data['customer_id'] ?? $saleOrder->customer_id,
                'order_date' => $data['order_date'] ?? $saleOrder->order_date,
                'notes' => $data['notes'] ?? $saleOrder->notes,
            ]);

            if (isset($data['items'])) {
                $saleOrder->items()->delete();

                foreach ($data['items'] as $item) {
                    $saleOrder->items()->create([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                    ]);
                }
            }

            $saleOrder->calculateTotal();

            return response()->json($saleOrder->load('items.product'));
        });
    }

    public function destroy(SaleOrder $saleOrder)
    {
        if (!in_array($saleOrder->status, ['draft', 'cancelled'])) {
            return response()->json(['message' => 'Cannot delete this order'], 422);
        }

        $saleOrder->delete();

        return response()->json(null, 204);
    }

    public function approve(SaleOrder $saleOrder)
    {
        if (!$saleOrder->canApprove()) {
            return response()->json(['message' => 'Order cannot be approved'], 422);
        }

        $saleOrder->approve();

        return response()->json([
            'message' => 'Order approved successfully',
            'data' => $saleOrder->fresh()
        ]);
    }

    public function ship(Request $request, SaleOrder $saleOrder)
    {
        if (!$saleOrder->canShip()) {
            return response()->json(['message' => 'Order cannot be shipped'], 422);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:sale_order_items,id',
            'items.*.quantity' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request, $saleOrder) {
            foreach ($request->items as $itemData) {
                $item = $saleOrder->items()->find($itemData['item_id']);

                if ($item) {
                    $newShipped = $item->quantity_shipped + $itemData['quantity'];
                    $item->update(['quantity_shipped' => min($newShipped, $item->quantity)]);

                    // Remove from stock
                    $this->stockService->removeStock(
                        $item->product,
                        $itemData['quantity'],
                        'Sale order shipment: ' . $saleOrder->order_number,
                        $saleOrder
                    );
                }
            }

            $saleOrder->update([
                'status' => 'shipped',
                'shipped_date' => now(),
            ]);

            return response()->json([
                'message' => 'Order shipped successfully',
                'data' => $saleOrder->fresh()->load('items')
            ]);
        });
    }

    public function deliver(SaleOrder $saleOrder)
    {
        if (!$saleOrder->canDeliver()) {
            return response()->json(['message' => 'Order cannot be delivered'], 422);
        }

        $saleOrder->update([
            'status' => 'delivered',
            'delivery_date' => now(),
        ]);

        return response()->json([
            'message' => 'Order delivered successfully',
            'data' => $saleOrder->fresh()
        ]);
    }

    public function cancel(SaleOrder $saleOrder)
    {
        if (!$saleOrder->canCancel()) {
            return response()->json(['message' => 'Order cannot be cancelled'], 422);
        }

        $saleOrder->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Order cancelled successfully',
            'data' => $saleOrder->fresh()
        ]);
    }
}
