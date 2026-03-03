<?php

namespace App\Services;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use App\Models\ProductionOrder;
use App\Models\SaleOrder;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Relatório de valoração de estoque
     */
    public function getInventoryValuation(): array
    {
        $products = Product::with('category')
            ->select(
                'id',
                'name',
                'sku',
                'stock_quantity',
                'unit_cost',
                'category_id',
                DB::raw('stock_quantity * unit_cost as total_value')
            )
            ->get();

        $rawMaterials = RawMaterial::with('category', 'supplier')
            ->select(
                'id',
                'name',
                'stock_quantity',
                'unit_cost',
                'category_id',
                'supplier_id',
                DB::raw('stock_quantity * unit_cost as total_value')
            )
            ->get();

        return [
            'products' => $products,
            'raw_materials' => $rawMaterials,
            'summary' => [
                'products_count' => $products->count(),
                'products_value' => $products->sum('total_value'),
                'raw_materials_count' => $rawMaterials->count(),
                'raw_materials_value' => $rawMaterials->sum('total_value'),
                'total_value' => $products->sum('total_value') + $rawMaterials->sum('total_value'),
            ],
        ];
    }

    /**
     * Relatório de movimentações de estoque
     */
    public function getStockMovementsReport($startDate = null, $endDate = null): array
    {
        $query = StockMovement::with(['item', 'user']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $movements = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total_in' => $movements->where('type', 'in')->sum('quantity'),
            'total_out' => $movements->where('type', 'out')->sum('quantity'),
            'total_adjustments' => $movements->where('type', 'adjustment')->count(),
        ];

        return [
            'movements' => $movements,
            'summary' => $summary,
        ];
    }

    /**
     * Relatório de estoque baixo
     */
    public function getLowStockReport(): array
    {
        $products = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->orWhere(function ($q) {
                $q->whereNotNull('min_stock_level')
                  ->whereColumn('stock_quantity', '<=', 'min_stock_level');
            })
            ->get();

        $rawMaterials = RawMaterial::whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->orWhere(function ($q) {
                $q->whereNotNull('min_stock_level')
                  ->whereColumn('stock_quantity', '<=', 'min_stock_level');
            })
            ->get();

        return [
            'products' => $products,
            'raw_materials' => $rawMaterials,
            'total_items' => $products->count() + $rawMaterials->count(),
        ];
    }

    /**
     * Relatório de produção
     */
    public function getProductionReport($startDate = null, $endDate = null): array
    {
        $query = ProductionOrder::with(['product', 'user', 'materials.rawMaterial']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total_orders' => $orders->count(),
            'completed' => $orders->where('status', 'completed')->count(),
            'in_progress' => $orders->where('status', 'in_progress')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
            'total_planned' => $orders->sum('quantity_planned'),
            'total_produced' => $orders->sum('quantity_produced'),
        ];

        return [
            'orders' => $orders,
            'summary' => $summary,
        ];
    }

    /**
     * Relatório de vendas
     */
    public function getSalesReport($startDate = null, $endDate = null): array
    {
        $query = SaleOrder::with(['customer', 'items.product']);

        if ($startDate) {
            $query->whereDate('order_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('order_date', '<=', $endDate);
        }

        $orders = $query->orderBy('order_date', 'desc')->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_amount' => $orders->sum('total_amount'),
            'delivered' => $orders->where('status', 'delivered')->count(),
            'pending' => $orders->whereIn('status', ['draft', 'pending', 'approved'])->count(),
        ];

        return [
            'orders' => $orders,
            'summary' => $summary,
        ];
    }

    /**
     * Relatório de compras
     */
    public function getPurchaseReport($startDate = null, $endDate = null): array
    {
        $query = PurchaseOrder::with(['supplier', 'items.rawMaterial']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_amount' => $orders->sum('total_amount'),
            'received' => $orders->where('status', 'received')->count(),
            'pending' => $orders->whereIn('status', ['draft', 'pending', 'approved'])->count(),
        ];

        return [
            'orders' => $orders,
            'summary' => $summary,
        ];
    }

    /**
     * Dashboard stats
     */
    public function getDashboardStats(): array
    {
        return [
            'inventory' => $this->getInventorySummary(),
            'orders' => $this->getOrdersSummary(),
            'alerts' => $this->getAlertsSummary(),
        ];
    }

    private function getInventorySummary(): array
    {
        $productsValue = Product::sum(DB::raw('stock_quantity * unit_cost'));
        $rawMaterialsValue = RawMaterial::sum(DB::raw('stock_quantity * unit_cost'));

        return [
            'products_count' => Product::count(),
            'raw_materials_count' => RawMaterial::count(),
            'total_value' => $productsValue + $rawMaterialsValue,
        ];
    }

    private function getOrdersSummary(): array
    {
        return [
            'pending_purchase_orders' => PurchaseOrder::whereIn('status', ['pending', 'approved'])->count(),
            'pending_sale_orders' => SaleOrder::whereIn('status', ['pending', 'approved'])->count(),
            'in_progress_production' => ProductionOrder::where('status', 'in_progress')->count(),
        ];
    }

    private function getAlertsSummary(): array
    {
        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')->count();
        $lowStockRawMaterials = RawMaterial::whereColumn('stock_quantity', '<=', 'min_stock_level')->count();

        return [
            'low_stock_products' => $lowStockProducts,
            'low_stock_raw_materials' => $lowStockRawMaterials,
            'total_alerts' => $lowStockProducts + $lowStockRawMaterials,
        ];
    }
}
