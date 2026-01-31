<?php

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
};
