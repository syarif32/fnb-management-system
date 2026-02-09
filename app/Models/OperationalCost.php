<?php
namespace App\Models;

use App\Enums\OperationalCostType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationalCost extends Model
{
    protected $fillable = [
        'store_id',
        'category_id',
        'amount',
        'description',
        'date',
        'type',
        'is_recurring',
        'recurring_frequency'
    ];

    protected $casts = [
        'type' => OperationalCostType::class,
        'date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(OperationalCostCategory::class);
    }
}