<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Enums\StockMovementType;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Menambah stok masuk (Restock).
     */
    public function adjustStock(int $productId, int $quantity, StockMovementType $type, string $notes = null)
    {
        return DB::transaction(function () use ($productId, $quantity, $type, $notes) {
            $product = Product::findOrFail($productId);
            
            // Gunakan helper updateStock yang sudah ada di model Product
            // 'in' untuk masuk, 'out' untuk keluar/adjustment negatif
            $movement = ($type === StockMovementType::IN) ? 'in' : 'out';
            
            $product->updateStock($quantity, $movement, $notes);

            return $product;
        });
    }

    /**
     * Mendapatkan daftar produk dengan stok rendah (Low Stock Alert).
     */
    public function getLowStockProducts(int $storeId)
    {
        return Product::where('store_id', $storeId)
            ->where('track_stock', true)
            ->whereRaw('stock_quantity <= min_stock')
            ->get();
    }
}