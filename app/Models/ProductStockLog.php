<?php

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ProductStockLog extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'type',           // Menggunakan Enum StockMovementType (in/out/adjustment)
        'quantity',
        'stock_before',
        'stock_after',
        'notes',
        'reference_type', // Untuk relasi polymorphic (misal: terkait Transaction)
        'reference_id'
    ];

    protected $casts = [
        'type' => StockMovementType::class,
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
    ];

    /**
     * Relasi ke Produk
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke User yang melakukan perubahan stok
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Polymorphic untuk referensi (misal ke model Transaction)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}