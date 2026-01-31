<?php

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
};
