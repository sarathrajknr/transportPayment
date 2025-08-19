<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('boarding_point_route', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boarding_point_id')->constrained()->onDelete('cascade');
            $table->foreignId('route_id')->constrained('bus_routes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boarding_point_route');
    }
};
