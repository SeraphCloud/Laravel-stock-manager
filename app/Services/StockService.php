<?php

namespace App\Services;

use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    public function addStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            $item->increment('current_quantity', $quantity);

            return $this->createMovement($item, 'in', $quantity, $reason, $reference);
        });
    }

    public function removeStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            if (!config('stock.allow_negative_stock', false) && $item->current_quantity < $quantity) {
                throw new \Exception('Estoque insuficiente. Disponível: ' . $item->current_quantity);
            }

            $item->decrement('current_quantity', $quantity);

            return $this->createMovement($item, 'out', $quantity, $reason, $reference);
        });
    }

    public function adjustStock($item, float $newQuantity, string $reason): StockMovement
    {
        return DB::transaction(function () use ($item, $newQuantity, $reason) {
            $difference = $newQuantity - $item->current_quantity;
            $type = $difference >= 0 ? 'in' : 'out';

            $item->update(['current_quantity' => $newQuantity]);

            return $this->createMovement($item, $type, abs($difference), $reason);
        });
    }

    private function createMovement($item, string $type, float $quantity, string $reason, $reference = null): StockMovement
    {
        $userId = Auth::id();
        if (!$userId) {
            throw new \Exception('User must be authenticated to create stock movements');
        }

        $data = [
            'type' => $type,
            'item_type' => get_class($item),
            'item_id' => $item->id,
            'quantity' => $quantity,
            'balance_after' => $item->fresh()->current_quantity,
            'reason' => $reason,
            'user_id' => $userId,
        ];

        if ($reference) {
            $data['reference_type'] = get_class($reference);
            $data['reference_id'] = $reference->id;
        }

        return StockMovement::create($data);
    }

    public function calculateAverageCost($item, float $newQuantity, float $newCost): float
    {
        $currentQty = $item->current_quantity;
        $currentCost = $item->unit_price;

        $totalQty = $currentQty + $newQuantity;

        if ($totalQty <= 0) {
            return $newCost;
        }

        $totalValue = ($currentQty * $currentCost) + ($newQuantity * $newCost);
        return $totalValue / $totalQty;
    }

    public function getLowStockItems(): array
    {
        $products = \App\Models\Product::lowStock()->get();
        $rawMaterials = \App\Models\RawMaterial::lowStock()->get();

        return [
            'products' => $products,
            'raw_materials' => $rawMaterials,
        ];
    }

    public function getInventoryValue(): array
    {
        $productsValue = \App\Models\Product::sum(DB::raw('current_quantity * unit_cost'));
        $rawMaterialsValue = \App\Models\RawMaterial::sum(DB::raw('current_quantity * unit_price'));

        return [
            'products' => $productsValue,
            'raw_materials' => $rawMaterialsValue,
            'total' => $productsValue + $rawMaterialsValue,
        ];
    }
}
