#!/bin/bash

# FnB Management System - Migration Files Generator Part 3
# Attendance and Orders

cd /home/claude/fnb-management-system/database/migrations

DATE=$(date +%Y_%m_%d)
COUNTER=100011

create_migration() {
    local name=$1
    local content=$2
    COUNTER=$((COUNTER + 1))
    filename="${DATE}_${COUNTER}_${name}.php"
    echo "$content" > "$filename"
    echo "✅ Created: $filename"
}

# 12. Attendance Settings
create_migration "create_attendance_settings_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("attendance_settings", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->time("check_in_start");
            $table->time("check_in_end");
            $table->time("check_out_start");
            $table->time("check_out_end");
            $table->integer("late_threshold_minutes")->default(15);
            $table->decimal("late_penalty_amount", 10, 2)->default(0);
            $table->decimal("absent_penalty_amount", 10, 2)->default(0);
            $table->boolean("require_gps")->default(true);
            $table->boolean("require_face_recognition")->default(false);
            $table->integer("max_check_in_distance")->default(100);
            $table->boolean("is_active")->default(true);
            $table->timestamps();
            
            $table->index("store_id");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("attendance_settings");
    }
};'

# 13. Attendances
create_migration "create_attendances_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("attendances", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("user_id")->constrained()->cascadeOnDelete();
            $table->date("attendance_date");
            $table->time("check_in_time")->nullable();
            $table->time("check_out_time")->nullable();
            $table->decimal("check_in_latitude", 10, 7)->nullable();
            $table->decimal("check_in_longitude", 10, 7)->nullable();
            $table->decimal("check_out_latitude", 10, 7)->nullable();
            $table->decimal("check_out_longitude", 10, 7)->nullable();
            $table->string("check_in_photo")->nullable();
            $table->string("check_out_photo")->nullable();
            $table->string("status");
            $table->integer("late_duration_minutes")->default(0);
            $table->decimal("penalty_amount", 10, 2)->default(0);
            $table->text("notes")->nullable();
            $table->text("admin_notes")->nullable();
            $table->timestamps();
            
            $table->unique(["store_id", "user_id", "attendance_date"]);
            $table->index("store_id");
            $table->index("user_id");
            $table->index("attendance_date");
            $table->index("status");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("attendances");
    }
};'

# 14. Guest Orders (QR Code System)
create_migration "create_guest_orders_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("guest_orders", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->string("order_number")->unique();
            $table->string("qr_code")->unique();
            $table->string("guest_name")->nullable();
            $table->string("guest_phone")->nullable();
            $table->string("table_number")->nullable();
            $table->json("items");
            $table->decimal("total_amount", 15, 2);
            $table->string("status")->default("pending");
            $table->foreignId("processed_by")->nullable()->constrained("users")->nullOnDelete();
            $table->timestamp("expires_at");
            $table->timestamp("completed_at")->nullable();
            $table->text("notes")->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("order_number");
            $table->index("qr_code");
            $table->index("status");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("guest_orders");
    }
};'

# 15. Bulk Orders (Registered Users)
create_migration "create_bulk_orders_table" '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("bulk_orders", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->foreignId("customer_id")->constrained("users")->cascadeOnDelete();
            $table->string("order_number")->unique();
            $table->string("order_type");
            $table->json("items");
            $table->decimal("subtotal", 15, 2);
            $table->decimal("discount_amount", 15, 2)->default(0);
            $table->decimal("total_amount", 15, 2);
            $table->string("status")->default("pending");
            $table->date("delivery_date");
            $table->time("delivery_time")->nullable();
            $table->text("delivery_address")->nullable();
            $table->decimal("down_payment", 15, 2)->default(0);
            $table->decimal("remaining_payment", 15, 2);
            $table->string("payment_method")->nullable();
            $table->string("payment_status")->default("pending");
            $table->foreignId("processed_by")->nullable()->constrained("users")->nullOnDelete();
            $table->text("customer_notes")->nullable();
            $table->text("admin_notes")->nullable();
            $table->timestamp("confirmed_at")->nullable();
            $table->timestamp("completed_at")->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("store_id");
            $table->index("customer_id");
            $table->index("order_number");
            $table->index("status");
            $table->index("delivery_date");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("bulk_orders");
    }
};'

echo ""
echo "🎉 Part 3 migration files created successfully!"
echo ""
echo "All migration files have been created!"
echo "Run them with: php artisan migrate"
