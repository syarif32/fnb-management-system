<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    /**
     * Membuat transaksi baru beserta item dan mengurangi stok produk.
     */

public function createTransaction(array $data, array $items)
{
    return \DB::transaction(function () use ($data, $items) {
        // Melengkapi data header sesuai migrasi
        $data['order_type'] = $data['order_type'] ?? 'dine-in';
        $data['subtotal'] = $data['total_amount'];

        // 1. Simpan Header
        $transaction = \App\Models\Transaction::create($data);

        // 2. Simpan Detail Item dengan data lengkap
        foreach ($items as $item) {
            $product = \App\Models\Product::findOrFail($item['product_id']);

            $transaction->items()->create([
                'product_id'    => $product->id,
                'product_name'  => $product->name,
                'product_sku'   => $product->sku,
                'quantity'      => $item['quantity'],
                'cost_price'    => $product->cost_price,
                'unit_price'    => $product->selling_price,
                'subtotal'      => $product->selling_price * $item['quantity'],
                'profit_amount' => ($product->selling_price - $product->cost_price) * $item['quantity'],
            ]);

            // 3. Potong Stok
            if ($product->track_stock) {
    // Kurangi stok dan catat log sebagai 'out'
    app(StockService::class)->adjustStock(
        $product, 
        $item['quantity'], 
        'out', 
        "Penjualan Transaksi #{$transaction->transaction_number}"
    );
}
        }

        return $transaction;
    });
}
}