<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    // Masukkan semua kolom yang ada di migrasi agar bisa disimpan (Mass Assignment)
    protected $fillable = [
        'transaction_id', 
        'product_id', 
        'product_name', 
        'product_sku',
        'quantity', 
        'cost_price', 
        'unit_price', 
        'discount_percentage',
        'discount_amount', 
        'subtotal', 
        'profit_amount', 
        'notes'
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}