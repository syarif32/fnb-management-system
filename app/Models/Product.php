<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'store_id',
        'category_id',
        'sku',
        'name',
        'slug',
        'description',
        'image',
        'cost_price',
        'selling_price',
        'discount_percentage',
        'discount_start_date',
        'discount_end_date',
        'stock_quantity',
        'min_stock',
        'track_stock',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_start_date' => 'date',
        'discount_end_date' => 'date',
        'stock_quantity' => 'integer',
        'min_stock' => 'integer',
        'track_stock' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(ProductStockLog::class);
    }

    // Accessors
    public function getFinalPriceAttribute(): float
    {
        if ($this->hasActiveDiscount()) {
            $discountAmount = ($this->selling_price * $this->discount_percentage) / 100;
            return $this->selling_price - $discountAmount;
        }
        return $this->selling_price;
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->cost_price == 0) return 0;
        return (($this->final_price - $this->cost_price) / $this->cost_price) * 100;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->track_stock && $this->stock_quantity <= $this->min_stock;
    }

    // Helper methods
    public function hasActiveDiscount(): bool
    {
        if (!$this->discount_percentage || $this->discount_percentage == 0) {
            return false;
        }

        $today = now()->toDateString();
        
        if ($this->discount_start_date && $this->discount_end_date) {
            return $today >= $this->discount_start_date && $today <= $this->discount_end_date;
        }

        return true;
    }

    public function updateStock(int $quantity, string $type = 'out', ?string $notes = null): void
    {
        if (!$this->track_stock) return;

        $stockBefore = $this->stock_quantity;
        
        if ($type === 'in') {
            $this->increment('stock_quantity', $quantity);
        } else {
            $this->decrement('stock_quantity', $quantity);
        }

        $this->stockLogs()->create([
            'user_id' => auth()->id(),
            'type' => $type,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->fresh()->stock_quantity,
            'notes' => $notes,
        ]);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'selling_price', 'stock_quantity', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Events
    protected static function booted()
    {
        static::creating(function ($product) {
            if (!$product->sku) {
                $product->sku = generate_sku();
            }
            if (!$product->slug) {
                $product->slug = \Illuminate\Support\Str::slug($product->name);
            }
        });
    }
    public function canSell(int $quantity = 1): bool
{
    // Produk harus aktif dan tersedia
    if (!$this->is_active || !$this->is_available) {
        return false;
    }

    // Jika fitur track_stock aktif, cek sisa stok
    if ($this->track_stock && $this->stock_quantity < $quantity) {
        return false;
    }

    return true;
}
}
