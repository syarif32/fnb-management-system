<?php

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
};
