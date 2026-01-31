<?php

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
};
