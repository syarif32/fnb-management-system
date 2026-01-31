<?php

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
};
