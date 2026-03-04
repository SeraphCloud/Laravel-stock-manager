<?php

namespace App\Services;

use App\Models\ProductionOrder;
use App\Models\ProductionOrderMaterial;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function validateMaterials(ProductionOrder $order): array
    {
        $missing = [];
        $product = $order->product;

        foreach ($product->rawMaterials as $rawMaterial) {
            $requiredQty = $rawMaterial->pivot->quantity_required * $order->quantity_planned;
            $wastePercentage = $rawMaterial->pivot->waste_percentage / 100;
            $totalRequired = $requiredQty * (1 + $wastePercentage);

            if ($rawMaterial->stock_quantity < $totalRequired) {
                $missing[] = [
                    'raw_material' => $rawMaterial->name,
                    'required' => $totalRequired,
                    'available' => $rawMaterial->stock_quantity,
                    'missing' => $totalRequired - $rawMaterial->stock_quantity,
                ];
            }
        }

        return $missing;
    }

    public function startProduction(ProductionOrder $order): bool
    {
        $missing = $this->validateMaterials($order);

        if (!empty($missing)) {
            throw new \Exception('Materiais insuficientes: ' . json_encode($missing));
        }

        return DB::transaction(function () use ($order) {
            $product = $order->product;

            foreach ($product->rawMaterials as $rawMaterial) {
                $requiredQty = $rawMaterial->pivot->quantity_required * $order->quantity_planned;
                $wastePercentage = $rawMaterial->pivot->waste_percentage / 100;
                $totalRequired = $requiredQty * (1 + $wastePercentage);

                ProductionOrderMaterial::create([
                    'production_order_id' => $order->id,
                    'raw_material_id' => $rawMaterial->id,
                    'quantity_required' => $totalRequired,
                ]);

                $this->stockService->removeStock(
                    $rawMaterial,
                    $totalRequired,
                    'Consumo para produção #' . $order->order_number,
                    $order
                );
            }

            $order->update([
                'status' => 'in_progress',
                'start_date' => now(),
            ]);

            return true;
        });
    }

    public function completeProduction(ProductionOrder $order, float $quantityProduced, array $wasteData = []): bool
    {
        return DB::transaction(function () use ($order, $quantityProduced, $wasteData) {
            $product = $order->product;

            foreach ($order->materials as $material) {
                $wasted = $wasteData[$material->raw_material_id] ?? 0;
                $used = $material->quantity_required - $wasted;

                $material->update([
                    'quantity_used' => max(0, $used),
                    'quantity_wasted' => $wasted,
                ]);
            }

            $productionCost = $product->calculateProductionCost($quantityProduced);
            $unitCost = $quantityProduced > 0 ? $productionCost / $quantityProduced : 0;

            if ($quantityProduced > 0) {
                $this->stockService->addStock(
                    $product,
                    $quantityProduced,
                    'Produção completada #' . $order->order_number,
                    $order
                );

                $newAvgCost = $this->stockService->calculateAverageCost($product, $quantityProduced, $unitCost);
                $product->update(['unit_price' => $newAvgCost]);
            }

            $order->update([
                'status' => 'completed',
                'quantity_produced' => $quantityProduced,
                'end_date' => now(),
            ]);

            return true;
        });
    }

    public function cancelProduction(ProductionOrder $order): bool
    {
        if ($order->status === 'completed') {
            throw new \Exception('Não é possível cancelar uma produção já completada');
        }

        return DB::transaction(function () use ($order) {
            if ($order->status === 'in_progress') {
                foreach ($order->materials as $material) {
                    $this->stockService->addStock(
                        $material->rawMaterial,
                        $material->quantity_required,
                        'Devolução por cancelamento #' . $order->order_number,
                        $order
                    );
                }
            }

            $order->update(['status' => 'cancelled']);

            return true;
        });
    }
}
