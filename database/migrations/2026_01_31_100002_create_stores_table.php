<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("stores", function (Blueprint $table) {
            $table->id();
            $table->foreignId("owner_id")->constrained("users")->cascadeOnDelete();
            $table->string("name");
            $table->string("slug")->unique();
            $table->text("address");
            $table->decimal("latitude", 10, 7)->nullable();
            $table->decimal("longitude", 10, 7)->nullable();
            $table->integer("geofence_radius")->default(100);
            $table->string("phone")->nullable();
            $table->string("email")->nullable();
            $table->string("logo")->nullable();
            $table->time("opening_time")->nullable();
            $table->time("closing_time")->nullable();
            $table->json("operating_days")->nullable();
            $table->boolean("is_active")->default(true);
            $table->text("description")->nullable();
            $table->decimal('tax_percentage', 5, 2)->default(0);
$table->decimal('service_charge_percentage', 5, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index("owner_id");
            $table->index("slug");
            $table->index("is_active");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("stores");
    }
};
