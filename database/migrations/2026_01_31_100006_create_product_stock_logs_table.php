<?php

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
};
