<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductStockLog;
use Illuminate\Support\Facades\DB;
use App\Enums\StockMovementType;

class StockService
{
    /**
     * Menyesuaikan stok produk dan mencatat log.
     */
    public function adjustStock(Product $product, int $quantity, string $type, ?string $notes = null): void
    {
        DB::transaction(function () use ($product, $quantity, $type, $notes) {
            $oldStock = $product->stock_quantity;
            
            // Tentukan apakah menambah atau mengurangi
            if (in_array($type, [StockMovementType::OUT->value, StockMovementType::DAMAGE->value, StockMovementType::ADJUSTMENT->value])) {
                $product->decrement('stock_quantity', $quantity);
            } else {
                $product->increment('stock_quantity', $quantity);
            }

            // Catat riwayat perubahan stok
            ProductStockLog::create([
                'product_id' => $product->id,
                'user_id'    => auth()->id(), // User yang melakukan perubahan
                'type'       => $type,
                'quantity'   => $quantity,
                'old_stock'  => $oldStock,
                'new_stock'  => $product->fresh()->stock_quantity,
                'notes'      => $notes,
            ]);
        });
    }
}