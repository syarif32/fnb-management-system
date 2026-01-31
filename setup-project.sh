#!/bin/bash

###############################################################################
# FnB Management System - Complete Project Setup Script
# This script automates the entire project setup process
###############################################################################

set -e  # Exit on error

echo "🍽️  FnB Management System - Project Setup"
echo "========================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print success message
success() {
    echo -e "${GREEN}✅ $1${NC}"
}

# Function to print error message
error() {
    echo -e "${RED}❌ $1${NC}"
}

# Function to print info message
info() {
    echo -e "${YELLOW}ℹ️  $1${NC}"
}

cd /home/claude/fnb-management-system

# Step 1: Run migration generators
info "Creating migration files..."
chmod +x create-migrations-part1.sh create-migrations-part2.sh create-migrations-part3.sh
./create-migrations-part1.sh
./create-migrations-part2.sh
./create-migrations-part3.sh
success "Migration files created"

# Step 2: Create additional models
info "Creating additional models..."

# Product model
cat > app/Models/Product.php << 'EOFMODEL'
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
}
EOFMODEL

success "Product model created"

# ProductCategory model
cat > app/Models/ProductCategory.php << 'EOFMODEL'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id',
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function activeProducts(): HasMany
    {
        return $this->products()->where('is_active', true);
    }

    protected static function booted()
    {
        static::creating(function ($category) {
            if (!$category->slug) {
                $category->slug = \Illuminate\Support\Str::slug($category->name);
            }
        });
    }
}
EOFMODEL

success "ProductCategory model created"

# Transaction model
cat > app/Models/Transaction.php << 'EOFMODEL'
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
EOFMODEL

success "Transaction model created"

info "All core models created successfully!"

# Step 3: Create configuration files
info "Creating configuration files..."

cat > config/fnb.php << 'EOFCONFIG'
<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Face Recognition Settings
    |--------------------------------------------------------------------------
    */
    'face_recognition' => [
        'enabled' => env('FACE_RECOGNITION_ENABLED', true),
        'threshold' => env('FACE_RECOGNITION_THRESHOLD', 0.6),
    ],

    /*
    |--------------------------------------------------------------------------
    | Geofencing Settings
    |--------------------------------------------------------------------------
    */
    'geofencing' => [
        'enabled' => env('GEOFENCE_ENABLED', true),
        'default_radius' => env('GEOFENCE_RADIUS', 100), // meters
    ],

    /*
    |--------------------------------------------------------------------------
    | Transaction Settings
    |--------------------------------------------------------------------------
    */
    'transaction' => [
        'hash_algorithm' => env('TRANSACTION_HASH_ALGORITHM', 'sha256'),
        'allow_edit' => env('TRANSACTION_ALLOW_EDIT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Attendance Settings
    |--------------------------------------------------------------------------
    */
    'attendance' => [
        'late_threshold' => env('ATTENDANCE_LATE_THRESHOLD', 15), // minutes
        'gps_enabled' => env('ATTENDANCE_GPS_ENABLED', true),
        'face_required' => env('ATTENDANCE_FACE_REQUIRED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Order Settings
    |--------------------------------------------------------------------------
    */
    'order' => [
        'guest_expiry_hours' => env('ORDER_GUEST_EXPIRY_HOURS', 2),
        'bulk_minimum' => env('ORDER_BULK_MINIMUM', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Financial Settings
    |--------------------------------------------------------------------------
    */
    'financial' => [
        'tax_percentage' => env('TAX_PERCENTAGE', 11),
        'service_charge_percentage' => env('SERVICE_CHARGE_PERCENTAGE', 5),
        'currency' => 'IDR',
        'currency_symbol' => 'Rp',
    ],
];
EOFCONFIG

success "Configuration file created"

# Step 4: Create README for development
cat > DEVELOPMENT.md << 'EOFDEV'
# 🛠️ Development Guide

## Project Structure

```
fnb-management-system/
├── app/
│   ├── Enums/              # PHP 8.1+ Enums (9 files) ✅
│   ├── Models/             # Eloquent Models (14 files) ⏳
│   ├── Http/
│   │   ├── Controllers/    # Request handlers
│   │   ├── Middleware/     # Custom middleware
│   │   └── Requests/       # Form requests
│   ├── Services/           # Business logic
│   ├── Actions/            # Single-purpose actions
│   └── Helpers/            # Helper functions ✅
├── database/
│   └── migrations/         # Database migrations (15+ files) ✅
├── resources/
│   └── js/
│       ├── Components/     # React components
│       └── Pages/          # Inertia pages
└── config/
    └── fnb.php            # Custom config ✅
```

## Current Status

### ✅ Completed
- Project structure
- All 9 Enums
- 3 Core models (User, Store, Product)
- All migration files
- Helper functions
- Configuration file

### ⏳ In Progress
- Remaining 11 models
- Controllers
- Services layer

### 📋 Todo
- Frontend components
- Tests
- Seeders

## Next Steps

1. **Create remaining models:**
   ```bash
   php artisan make:model TransactionItem
   php artisan make:model ProductStockLog
   php artisan make:model OperationalCost
   php artisan make:model OperationalCostCategory
   php artisan make:model Attendance
   php artisan make:model AttendanceSetting
   php artisan make:model GuestOrder
   php artisan make:model BulkOrder
   ```

2. **Run migrations:**
   ```bash
   php artisan migrate
   ```

3. **Create seeders:**
   ```bash
   php artisan make:seeder RoleAndPermissionSeeder
   php artisan make:seeder UserSeeder
   ```

4. **Start development server:**
   ```bash
   php artisan serve
   npm run dev
   ```

## Key Features

### 🔒 Security
- Role-based access control (Spatie Permission)
- 2FA authentication
- Face recognition support
- Activity logging

### 💰 Financial
- Immutable transactions (hash chain)
- Real-time profit calculation
- Operational cost tracking
- Multi-payment methods

### 📍 Location
- GPS-based geofencing
- Distance calculations
- Attendance tracking

### 📊 Reporting
- Daily/monthly profit reports
- Transaction analytics
- Stock management
- Attendance reports

## Development Commands

```bash
# Clear caches
php artisan optimize:clear

# Run tests
php artisan test

# Generate IDE helpers
php artisan ide-helper:generate
php artisan ide-helper:models

# Database
php artisan migrate:fresh --seed
php artisan db:seed --class=RoleAndPermissionSeeder

# Queue
php artisan queue:work
```

## Coding Standards

- Follow PSR-12
- Use type hints
- Document complex methods
- Write tests for critical features
- Use Enums instead of constants

## Git Workflow

```bash
# Feature branch
git checkout -b feature/your-feature
git add .
git commit -m "feat: description"
git push origin feature/your-feature

# Main branches
- main: Production
- develop: Development
- feature/*: Features
```

EOFDEV

success "Development guide created"

echo ""
echo "======================================"
success "Project setup completed!"
echo "======================================"
echo ""
echo "📁 Project location: /home/claude/fnb-management-system"
echo ""
echo "Next steps:"
echo "1. Review all generated files"
echo "2. Create remaining models"
echo "3. Set up database and run migrations"
echo "4. Start building services and controllers"
echo ""
echo "Happy coding! 🚀"
