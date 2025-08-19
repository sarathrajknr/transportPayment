<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_passes', function (Blueprint $table) {
            $table->id();
            $table->string('passenger_name');
            $table->string('phone_number');
            $table->date('date');
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('route_id')->nullable();
            $table->string('destination')->nullable();
            $table->longText('remarks');
            $table->timestamps();

            $table->foreign('route_id')->references('id')->on('bus_routes')->nullOnDelete('cascade');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->nullOnDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_passes');
    }
};
