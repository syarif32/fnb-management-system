<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'password',
        'face_encoding',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'two_factor_secret',
        'two_factor_enabled',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'face_encoding',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
        'is_active' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'password' => 'hashed',
    ];

    // ==================== RELATIONSHIPS ====================

    public function ownedStores(): HasMany
    {
        return $this->hasMany(Store::class, 'owner_id');
    }

    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(Store::class, 'store_user')
            ->withPivot(['role', 'is_active'])
            ->withTimestamps();
    }

    public function activeStores(): BelongsToMany
    {
        return $this->stores()->wherePivot('is_active', true);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'cashier_id');
    }

    public function operationalCosts(): HasMany
    {
        return $this->hasMany(OperationalCost::class, 'created_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function bulkOrders(): HasMany
    {
        return $this->hasMany(BulkOrder::class, 'customer_id');
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeWithFaceRecognition($query)
    {
        return $query->whereNotNull('face_encoding');
    }

    public function scopeCashiers($query)
    {
        return $query->role('cashier');
    }

    // ==================== ACCESSORS ====================

    public function getHasFaceRecognitionAttribute(): bool
    {
        return !is_null($this->face_encoding);
    }

    public function getIsTwoFactorEnabledAttribute(): bool
    {
        return $this->two_factor_enabled === true && !is_null($this->two_factor_secret);
    }
    public function attendanceSetting() {
    return $this->hasOne(AttendanceSetting::class);
}

    public function getIsOwnerAttribute(): bool
    {
        return $this->hasRole('owner');
    }

    public function getIsCashierAttribute(): bool
    {
        return $this->hasRole('cashier');
    }

    // ==================== HELPER METHODS ====================

    public function hasAccessToStore(int $storeId): bool
    {
        return $this->ownedStores()->where('id', $storeId)->exists() ||
               $this->activeStores()->where('id', $storeId)->exists();
    }

    public function getRoleInStore(int $storeId): ?string
    {
        $pivotData = $this->stores()->where('store_id', $storeId)->first();
        return $pivotData ? $pivotData->pivot->role : null;
    }

    public function canCheckAttendance(): bool
    {
        return $this->hasAnyRole(['staff', 'cashier', 'manager']);
    }

    public function canCreateTransaction(): bool
    {
        return $this->hasAnyRole(['cashier', 'manager', 'owner']);
    }

    public function canManageStore(int $storeId): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        return $this->ownedStores()->where('id', $storeId)->exists() ||
               $this->activeStores()->where('id', $storeId)->wherePivot('role', 'manager')->exists();
    }

    // ==================== ACTIVITY LOG ====================

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ==================== EVENTS ====================

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->is_active) {
                $user->is_active = true;
            }
        });
    }

    public function servedOrders(): HasMany
{
    return $this->hasMany(GuestOrder::class, 'waiter_id');
}
}
