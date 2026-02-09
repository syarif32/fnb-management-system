<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuestOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'table_number',
        'customer_name',
        'items', // Disimpan dalam format JSON
        'total_amount',
        'status',
        'notes',
        'waiter_id'
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
        'status' => OrderStatus::class,
    ];

    /**
     * Relasi ke Toko
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Relasi ke Pelayan (jika pesanan dibantu input oleh staff)
     */
    public function waiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }
}