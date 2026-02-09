<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BulkOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'customer_id',
        'order_number',
        'event_name',
        'event_date',
        'items', // JSON format
        'total_amount',
        'deposit_amount',
        'status',
        'notes'
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'items' => 'array',
        'total_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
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
     * Relasi ke Pelanggan (User)
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}