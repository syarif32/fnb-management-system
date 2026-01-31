<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("users", function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("email")->unique();
            $table->timestamp("email_verified_at")->nullable();
            $table->string("password");
            $table->string("phone")->nullable();
            $table->string("avatar")->nullable();
            $table->text("face_encoding")->nullable();
            $table->boolean("two_factor_enabled")->default(false);
            $table->string("two_factor_secret")->nullable();
            $table->text("two_factor_recovery_codes")->nullable();
            $table->timestamp("two_factor_confirmed_at")->nullable();
            $table->boolean("is_active")->default(true);
            $table->timestamp("last_login_at")->nullable();
            $table->string("last_login_ip")->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("email");
            $table->index("phone");
            $table->index("is_active");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("users");
    }
};
