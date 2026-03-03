<?php

namespace App\Services;

use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Adiciona estoque a um item
     */
    public function addStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            $item->increment('stock_quantity', $quantity);

            return $this->createMovement($item, 'in', $quantity, $reason, $reference);
        });
    }

    /**
     * Remove estoque de um item
     */
    public function removeStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            if (!config('stock.allow_negative_stock', false) && $item->stock_quantity < $quantity) {
                throw new \Exception('Estoque insuficiente. Disponível: ' . $item->stock_quantity);
            }

            $item->decrement('stock_quantity', $quantity);

            return $this->createMovement($item, 'out', $quantity, $reason, $reference);
        });
    }

    /**
     * Ajusta o estoque para um valor específico
     */
    public function adjustStock($item, float $newQuantity, string $reason): StockMovement
    {
        return DB::transaction(function () use ($item, $newQuantity, $reason) {
            $difference = $newQuantity - $item->stock_quantity;
            $type = $difference >= 0 ? 'in' : 'out';

            $item->update(['stock_quantity' => $newQuantity]);

            return $this->createMovement($item, $type, abs($difference), $reason);
        });
    }

    /**
     * Cria um registro de movimentação
     */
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
            'balance_after' => $item->fresh()->stock_quantity,
            'reason' => $reason,
            'user_id' => $userId,
        ];

        if ($reference) {
            $data['reference_type'] = get_class($reference);
            $data['reference_id'] = $reference->id;
        }

        return StockMovement::create($data);
    }

    /**
     * Calcula o custo médio ponderado
     */
    public function calculateAverageCost($item, float $newQuantity, float $newCost): float
    {
        $currentQty = $item->stock_quantity;
        $currentCost = $item->unit_cost;

        $totalQty = $currentQty + $newQuantity;

        if ($totalQty <= 0) {
            return $newCost;
        }

        $totalValue = ($currentQty * $currentCost) + ($newQuantity * $newCost);
        return $totalValue / $totalQty;
    }

    /**
     * Obtém itens com estoque baixo
     */
    public function getLowStockItems(): array
    {
        $products = \App\Models\Product::lowStock()->get();
        $rawMaterials = \App\Models\RawMaterial::lowStock()->get();

        return [
            'products' => $products,
            'raw_materials' => $rawMaterials,
        ];
    }

    /**
     * Calcula valor total do estoque
     */
    public function getInventoryValue(): array
    {
        $productsValue = \App\Models\Product::sum(DB::raw('stock_quantity * unit_cost'));
        $rawMaterialsValue = \App\Models\RawMaterial::sum(DB::raw('stock_quantity * unit_cost'));

        return [
            'products' => $productsValue,
            'raw_materials' => $rawMaterialsValue,
            'total' => $productsValue + $rawMaterialsValue,
        ];
    }
}
