<?php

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
};
