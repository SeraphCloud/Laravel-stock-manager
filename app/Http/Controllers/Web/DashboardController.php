<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\SaleOrder;
use App\Models\ProductionOrder;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'total_products' => Product::count(),
                'total_materials' => RawMaterial::count(),
                'low_stock_count' => RawMaterial::lowStock()->count(),
                'pending_purchases' => PurchaseOrder::pending()->count(),
                'pending_sales' => SaleOrder::pending()->count(),
                'pending_production' => ProductionOrder::pending()->count(),
                'in_progress_production' => ProductionOrder::inProgress()->count(),
            ],
            'recent_movements' => StockMovement::with('item:id,name,sku')
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn ($movement) => [
                    'id' => $movement->id,
                    'type' => $movement->type,
                    'quantity' => $movement->quantity,
                    'reason' => $movement->reason,
                    'created_at' => $movement->created_at,
                    'item' => $movement->item ? [
                        'name' => $movement->item->name,
                        'sku' => $movement->item->sku ?? null,
                    ] : null,
                ]),
        ]);
    }
}
