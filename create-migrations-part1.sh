#!/bin/bash

# FnB Management System - Migration Files Generator
# This script creates all migration files in proper order

cd /home/claude/fnb-management-system/database/migrations

# Migration counter for proper ordering
DATE=$(date +%Y_%m_%d)
COUNTER=100000

# Function to create migration
create_migration() {
    local name=$1
    local content=$2
    COUNTER=$((COUNTER + 1))
    filename="${DATE}_${COUNTER}_${name}.php"
    echo "$content" > "$filename"
    echo "✅ Created: $filename"
}

# 1. Users Table (Extended)
create_migration "create_users_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("users", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("email")->unique();
            $table->timestamp("email_verified_at")->nullable();
            $table->string("password");
            $table->string("phone")->nullable();
            $table->string("avatar")->nullable();
            $table->text("face_encoding")->nullable();
            $table->boolean("two_factor_enabled")->default(false);
            $table->string("two_factor_secret")->nullable();
            $table->text("two_factor_recovery_codes")->nullable();
            $table->timestamp("two_factor_confirmed_at")->nullable();
            $table->boolean("is_active")->default(true);
            $table->timestamp("last_login_at")->nullable();
            $table->string("last_login_ip")->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("email");
            $table->index("phone");
            $table->index("is_active");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("users");
    }
};'

# 2. Stores Table
create_migration "create_stores_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("stores", function (Blueprint $table) {
            $table->id();
            $table->foreignId("owner_id")->constrained("users")->cascadeOnDelete();
            $table->string("name");
            $table->string("slug")->unique();
            $table->text("address");
            $table->decimal("latitude", 10, 7)->nullable();
            $table->decimal("longitude", 10, 7)->nullable();
            $table->integer("geofence_radius")->default(100);
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->string("logo")->nullable();
            $table->time("opening_time")->nullable();
            $table->time("closing_time")->nullable();
            $table->json("operating_days")->nullable();
            $table->boolean("is_active")->default(true);
            $table->text("description")->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("owner_id");
            $table->index("slug");
            $table->index("is_active");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("stores");
    }
};'

# 3. Store-User Pivot
create_migration "create_store_user_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("store_user", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("user_id")->constrained()->cascadeOnDelete();
            $table->string("role")->default("staff");
            $table->boolean("is_active")->default(true);
            $table->timestamps();
            
            $table->unique(["store_id", "user_id"]);
            $table->index("store_id");
            $table->index("user_id");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("store_user");
    }
};'

# 4. Product Categories
create_migration "create_product_categories_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("product_categories", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->string("name");
            $table->string("slug");
            $table->text("description")->nullable();
            $table->string("icon")->nullable();
            $table->string("color")->default("#3B82F6");
            $table->integer("sort_order")->default(0);
            $table->boolean("is_active")->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("slug");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("product_categories");
    }
};'

# 5. Products Table
create_migration "create_products_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("products", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("category_id")->nullable()->constrained("product_categories")->nullOnDelete();
            $table->string("sku")->unique();
            $table->string("name");
            $table->string("slug");
            $table->text("description")->nullable();
            $table->string("image")->nullable();
            $table->decimal("cost_price", 15, 2)->default(0);
            $table->decimal("selling_price", 15, 2);
            $table->decimal("discount_percentage", 5, 2)->default(0);
            $table->date("discount_start_date")->nullable();
            $table->date("discount_end_date")->nullable();
            $table->integer("stock_quantity")->default(0);
            $table->integer("min_stock")->default(5);
            $table->boolean("track_stock")->default(true);
            $table->boolean("is_active")->default(true);
            $table->integer("sort_order")->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("category_id");
            $table->index("sku");
            $table->index("is_active");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("products");
    }
};'

echo ""
echo "🎉 All migration files created successfully!"
echo "📂 Location: database/migrations/"
echo ""
echo "Next steps:"
echo "1. Review migration files"
echo "2. Run: php artisan migrate"
