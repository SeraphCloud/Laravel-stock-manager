<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Services\StockService;

class DashboardController extends Controller
{
    protected $reportService;
    protected $stockService;

    public function __construct(ReportService $reportService, StockService $stockService)
    {
        $this->reportService = $reportService;
        $this->stockService = $stockService;
    }

    public function index()
    {
        $stats = $this->reportService->getDashboardStats();
        $lowStock = $this->stockService->getLowStockItems();

        return response()->json([
            'stats' => $stats,
            'low_stock' => $lowStock,
        ]);
    }

    public function stats()
    {
        return response()->json($this->reportService->getDashboardStats());
    }

    public function alerts()
    {
        $lowStock = $this->stockService->getLowStockItems();

        return response()->json([
            'low_stock_products' => count($lowStock['products']),
            'low_stock_raw_materials' => count($lowStock['raw_materials']),
            'items' => $lowStock,
        ]);
    }
}
