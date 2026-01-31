#!/bin/bash

# FnB Management System - Migration Files Generator Part 2
# Critical tables: Transactions, Operational Costs, Attendance

cd /home/claude/fnb-management-system/database/migrations

DATE=$(date +%Y_%m_%d)
COUNTER=100005

create_migration() {
    local name=$1
    local content=$2
    COUNTER=$((COUNTER + 1))
    filename="${DATE}_${COUNTER}_${name}.php"
    echo "$content" > "$filename"
    echo "✅ Created: $filename"
}

# 6. Product Stock Logs
create_migration "create_product_stock_logs_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("product_stock_logs", function (Blueprint $table) {
            $table->id();
            $table->foreignId("product_id")->constrained()->cascadeOnDelete();
            $table->foreignId("user_id")->constrained()->cascadeOnDelete();
            $table->string("type");
            $table->integer("quantity");
            $table->integer("stock_before");
            $table->integer("stock_after");
            $table->text("notes")->nullable();
            $table->string("reference_type")->nullable();
            $table->unsignedBigInteger("reference_id")->nullable();
            $table->timestamps();
            
            $table->index("product_id");
            $table->index(["reference_type", "reference_id"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("product_stock_logs");
    }
};'

# 7. Transactions Table (IMMUTABLE - CRITICAL)
create_migration "create_transactions_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("transactions", function (Blueprint $table) {
            $table->id();
            $table->string("transaction_number")->unique();
            $table->foreignId("store_id")->constrained()->restrictOnDelete();
            $table->foreignId("cashier_id")->constrained("users")->restrictOnDelete();
            $table->foreignId("customer_id")->nullable()->constrained("users")->nullOnDelete();
            $table->string("order_type");
            $table->string("payment_method");
            $table->string("payment_status")->default("pending");
            $table->string("payment_reference")->nullable();
            $table->decimal("subtotal", 15, 2);
            $table->decimal("discount_amount", 15, 2)->default(0);
            $table->decimal("tax_amount", 15, 2)->default(0);
            $table->decimal("service_charge", 15, 2)->default(0);
            $table->decimal("total_amount", 15, 2);
            $table->decimal("paid_amount", 15, 2)->default(0);
            $table->decimal("change_amount", 15, 2)->default(0);
            $table->text("notes")->nullable();
            $table->string("customer_name")->nullable();
            $table->string("customer_phone")->nullable();
            $table->text("delivery_address")->nullable();
            $table->string("table_number")->nullable();
            $table->string("previous_hash")->nullable();
            $table->string("current_hash")->nullable();
            $table->timestamp("completed_at")->nullable();
            $table->timestamps();
            
            $table->index("transaction_number");
            $table->index("store_id");
            $table->index("cashier_id");
            $table->index("payment_status");
            $table->index("created_at");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transactions");
    }
};'

# 8. Transaction Items
create_migration "create_transaction_items_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("transaction_items", function (Blueprint $table) {
            $table->id();
            $table->foreignId("transaction_id")->constrained()->restrictOnDelete();
            $table->foreignId("product_id")->constrained()->restrictOnDelete();
            $table->string("product_name");
            $table->string("product_sku");
            $table->integer("quantity");
            $table->decimal("cost_price", 15, 2);
            $table->decimal("unit_price", 15, 2);
            $table->decimal("discount_percentage", 5, 2)->default(0);
            $table->decimal("discount_amount", 15, 2)->default(0);
            $table->decimal("subtotal", 15, 2);
            $table->decimal("profit_amount", 15, 2);
            $table->text("notes")->nullable();
            $table->timestamps();
            
            $table->index("transaction_id");
            $table->index("product_id");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transaction_items");
    }
};'

# 9. Transaction Delete Logs (Audit Trail)
create_migration "create_transaction_delete_logs_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("transaction_delete_logs", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("deleted_by")->constrained("users")->restrictOnDelete();
            $table->string("transaction_number");
            $table->json("transaction_data");
            $table->text("reason");
            $table->string("approved_by")->nullable();
            $table->timestamps();
            
            $table->index("store_id");
            $table->index("transaction_number");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("transaction_delete_logs");
    }
};'

# 10. Operational Cost Categories
create_migration "create_operational_cost_categories_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("operational_cost_categories", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->string("name");
            $table->string("slug");
            $table->string("type");
            $table->string("icon")->nullable();
            $table->string("color")->default("#6B7280");
            $table->text("description")->nullable();
            $table->boolean("is_active")->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("type");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("operational_cost_categories");
    }
};'

# 11. Operational Costs (CRITICAL for profit calculation)
create_migration "create_operational_costs_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("operational_costs", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("category_id")->constrained("operational_cost_categories")->restrictOnDelete();
            $table->foreignId("created_by")->constrained("users")->restrictOnDelete();
            $table->string("title");
            $table->text("description")->nullable();
            $table->decimal("amount", 15, 2);
            $table->string("frequency");
            $table->date("cost_date");
            $table->string("receipt_file")->nullable();
            $table->string("vendor_name")->nullable();
            $table->text("notes")->nullable();
            $table->boolean("is_recurring")->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("category_id");
            $table->index("cost_date");
            $table->index("frequency");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("operational_costs");
    }
};'

echo ""
echo "🎉 Part 2 migration files created successfully!"
