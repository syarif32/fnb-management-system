<?php

namespace App\Services\Order;

use App\Models\GuestOrder;
use App\Models\BulkOrder;
use App\Enums\OrderStatus;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Membuat pesanan tamu via QR Code.
     */
    public function createGuestOrder(array $data)
    {
        return GuestOrder::create([
            'store_id' => $data['store_id'],
            'table_number' => $data['table_number'],
            'customer_name' => $data['customer_name'],
            'items' => $data['items'], // JSON Array
            'total_amount' => $data['total_amount'],
            'status' => OrderStatus::PENDING
        ]);
    }

    /**
     * Membuat Pre-order / Bulk Order.
     */
    public function createBulkOrder(array $data)
    {
        return BulkOrder::create([
            'store_id' => $data['store_id'],
            'customer_id' => auth()->id(),
            'order_number' => 'BULK-' . strtoupper(Str::random(8)),
            'event_name' => $data['event_name'],
            'event_date' => $data['event_date'],
            'items' => $data['items'],
            'total_amount' => $data['total_amount'],
            'deposit_amount' => $data['deposit_amount'] ?? 0,
            'status' => OrderStatus::PENDING
        ]);
    }
}