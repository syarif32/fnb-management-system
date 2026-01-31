<?php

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
};
