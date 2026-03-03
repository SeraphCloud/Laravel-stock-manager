<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function inventory()
    {
        return response()->json($this->reportService->getInventoryValuation());
    }

    public function movements(Request $request)
    {
        return response()->json(
            $this->reportService->getStockMovementsReport(
                $request->get('start_date'),
                $request->get('end_date')
            )
        );
    }

    public function lowStock()
    {
        return response()->json($this->reportService->getLowStockReport());
    }

    public function production(Request $request)
    {
        return response()->json(
            $this->reportService->getProductionReport(
                $request->get('start_date'),
                $request->get('end_date')
            )
        );
    }

    public function sales(Request $request)
    {
        return response()->json(
            $this->reportService->getSalesReport(
                $request->get('start_date'),
                $request->get('end_date')
            )
        );
    }

    public function purchases(Request $request)
    {
        return response()->json(
            $this->reportService->getPurchaseReport(
                $request->get('start_date'),
                $request->get('end_date')
            )
        );
    }
}
