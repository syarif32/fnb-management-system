<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Store extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'owner_id',
        'name',
        'slug',
        'address',
        'latitude',
        'longitude',
        'geofence_radius',
        'phone',
        'email',
        'logo',
        'opening_time',
        'closing_time',
        'operating_days',
        'is_active',
        'tax_percentage',
        'service_charge_percentage',
        'description',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'geofence_radius' => 'integer',
        'operating_days' => 'array',
        'is_active' => 'boolean',
    ];

    // ==================== RELATIONSHIPS ====================

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'store_user')
            ->withPivot(['role', 'is_active'])
            ->withTimestamps();
    }
    public function stocks()
    {
        return $this->hasMany(ProductStockLog::class);
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function operationalCosts(): HasMany
    {
        return $this->hasMany(OperationalCost::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function attendanceSetting(): HasOne
    {
        return $this->hasOne(AttendanceSetting::class);
    }

    public function guestOrders(): HasMany
    {
        return $this->hasMany(GuestOrder::class);
    }

    public function bulkOrders(): HasMany
    {
        return $this->hasMany(BulkOrder::class);
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('owner_id', $userId);
    }

    public function scopeWithinRadius($query, $latitude, $longitude, $radiusInMeters)
    {
        $earthRadius = 6371000; // meters

        return $query->selectRaw("
            *,
            (
                {$earthRadius} * acos(
                    cos(radians(?)) *
                    cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(latitude))
                )
            ) AS distance
        ", [$latitude, $longitude, $latitude])
            ->having('distance', '<=', $radiusInMeters)
            ->orderBy('distance');
    }

    // ==================== ACCESSORS ====================

    public function getIsOpenAttribute(): bool
    {
        if (!$this->opening_time || !$this->closing_time) {
            return true;
        }

        $now = now()->format('H:i:s');
        return $now >= $this->opening_time && $now <= $this->closing_time;
    }

    public function getIsOperatingTodayAttribute(): bool
    {
        if (!$this->operating_days) {
            return true;
        }

        $today = now()->dayOfWeek; // 0 = Sunday, 6 = Saturday
        return in_array($today, $this->operating_days);
    }

    // ==================== HELPER METHODS ====================

    public function isWithinGeofence(float $latitude, float $longitude): bool
    {
        if (!$this->latitude || !$this->longitude) {
            return true; // If no geofence set, allow
        }

        $distance = calculate_distance(
            $latitude,
            $longitude,
            $this->latitude,
            $this->longitude
        );

        return $distance <= $this->geofence_radius;
    }

    public function getDistanceFrom(float $latitude, float $longitude): float
    {
        if (!$this->latitude || !$this->longitude) {
            return 0;
        }

        return calculate_distance(
            $latitude,
            $longitude,
            $this->latitude,
            $this->longitude
        );
    }

    public function getDailyProfit(\Carbon\Carbon $date): float
    {
        $revenue = $this->transactions()
            ->whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $costs = $this->operationalCosts()
            ->whereDate('cost_date', $date)
            ->sum('amount');

        $transactionCosts = $this->transactions()
            ->whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->with('items')
            ->get()
            ->sum(function ($transaction) {
                return $transaction->items->sum(function ($item) {
                    return $item->cost_price * $item->quantity;
                });
            });

        return $revenue - $costs - $transactionCosts;
    }

    public function getMonthlyProfit(int $year, int $month): float
    {
        $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $revenue = $this->transactions()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $costs = $this->operationalCosts()
            ->whereBetween('cost_date', [$startDate, $endDate])
            ->sum('amount');

        $transactionCosts = $this->transactions()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('payment_status', 'paid')
            ->with('items')
            ->get()
            ->sum(function ($transaction) {
                return $transaction->items->sum(function ($item) {
                    return $item->cost_price * $item->quantity;
                });
            });

        return $revenue - $costs - $transactionCosts;
    }

    // ==================== ACTIVITY LOG ====================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'address', 'is_active', 'opening_time', 'closing_time'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== EVENTS ====================

    protected static function booted()
    {
        static::creating(function ($store) {
            if (!$store->slug) {
                $store->slug = \Illuminate\Support\Str::slug($store->name);
            }
            if (!$store->geofence_radius) {
                $store->geofence_radius = config('app.geofence_radius', 100);
            }
        });

        static::updating(function ($store) {
            if ($store->isDirty('name') && !$store->isDirty('slug')) {
                $store->slug = \Illuminate\Support\Str::slug($store->name);
            }
        });
    }
}
