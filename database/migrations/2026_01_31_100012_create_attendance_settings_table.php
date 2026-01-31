<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("attendance_settings", function (Blueprint $table) {
            $table->id();
            $table->foreignId("store_id")->constrained()->cascadeOnDelete();
            $table->time("check_in_start");
            $table->time("check_in_end");
            $table->time("check_out_start");
            $table->time("check_out_end");
            $table->integer("late_threshold_minutes")->default(15);
            $table->decimal("late_penalty_amount", 10, 2)->default(0);
            $table->decimal("absent_penalty_amount", 10, 2)->default(0);
            $table->boolean("require_gps")->default(true);
            $table->boolean("require_face_recognition")->default(false);
            $table->integer("max_check_in_distance")->default(100);
            $table->boolean("is_active")->default(true);
            $table->timestamps();
            
            $table->index("store_id");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("attendance_settings");
    }
};
