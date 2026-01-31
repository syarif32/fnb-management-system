<?php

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
};
