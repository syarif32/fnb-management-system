<?php

namespace App\Models;

use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    // IMMUTABLE - No soft deletes, no updates after completion
    public $timestamps = true;

    protected $fillable = [
        'transaction_number',
        'store_id',
        'cashier_id',
        'customer_id',
        'order_type',
        'payment_method',
        'payment_status',
        'payment_reference',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'service_charge',
        'total_amount',
        'paid_amount',
        'change_amount',
        'notes',
        'customer_name',
        'customer_phone',
        'delivery_address',
        'table_number',
        'previous_hash',
        'current_hash',
        'completed_at',
    ];

    protected $casts = [
        'order_type' => OrderType::class,
        'payment_method' => PaymentMethod::class,
        'payment_status' => PaymentStatus::class,
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Accessors
    public function getTotalProfitAttribute(): float
    {
        return $this->items->sum('profit_amount');
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->payment_status === PaymentStatus::PAID && !is_null($this->completed_at);
    }

    // Helper methods
    public function calculateHash(): string
    {
        $data = [
            'transaction_number' => $this->transaction_number,
            'store_id' => $this->store_id,
            'total_amount' => $this->total_amount,
            'completed_at' => $this->completed_at,
        ];

        return calculate_transaction_hash($this->id, $data, $this->previous_hash);
    }

    public function verifyIntegrity(): bool
    {
        return $this->current_hash === $this->calculateHash();
    }

    // Events
    protected static function booted()
    {
        static::creating(function ($transaction) {
            if (!$transaction->transaction_number) {
                $transaction->transaction_number = generate_transaction_number();
            }
        });

        static::created(function ($transaction) {
            // Get previous transaction
            $previousTransaction = static::where('store_id', $transaction->store_id)
                ->where('id', '<', $transaction->id)
                ->orderBy('id', 'desc')
                ->first();

            $transaction->previous_hash = $previousTransaction?->current_hash;
            $transaction->current_hash = $transaction->calculateHash();
            $transaction->saveQuietly(); // Save without triggering events
        });

        // Prevent updates after completion
        static::updating(function ($transaction) {
            if ($transaction->is_completed && !app()->runningInConsole()) {
                throw new \Exception('Cannot modify completed transaction');
            }
        });

        // Prevent deletion
        static::deleting(function ($transaction) {
            throw new \Exception('Transactions cannot be deleted. Use TransactionDeleteLog instead.');
        });
    }
}
