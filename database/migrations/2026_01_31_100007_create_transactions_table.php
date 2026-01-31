<?php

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
};
