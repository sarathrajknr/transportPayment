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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Bus', 'Car']);
            $table->string('busNo')->nullable();
            $table->string('registrationNo');
            $table->integer('capacity')->nullable();

            $table->string('driver_name')->nullable();
            $table->string('driver_phone_number')->nullable();
            $table->string('driver_email')->nullable();
            $table->string('bus_coordinator_name')->nullable();
            $table->string('bus_coordinator_phone_number')->nullable();
            $table->string('bus_coordinator_email')->nullable();
            // $table->unsignedBigInteger('driver_id')->nullable(); // From external DB
            // $table->unsignedBigInteger('coordinator_id')->nullable(); // From external DB

            $table->unsignedBigInteger('route_id')->nullable(); // Local FK
            $table->foreign('route_id')->references('id')->on('bus_routes')->nullOnDelete();

            $table->text('otherDetails')->nullable();
            $table->string('vehicleMaker');

            $table->date('insuranceFromDate');
            $table->date('insuranceToDate');
            $table->date('fitnessFromDate');
            $table->date('fitnessToDate');
            $table->date('taxFromDate');
            $table->date('taxToDate');
            $table->date('permitFromDate')->nullable();
            $table->date('permitToDate')->nullable();
            $table->date('pollutionFromDate');
            $table->date('pollutionToDate');

            $table->string('taxType');
            $table->boolean('hasRC')->default(true);
            $table->string('rcBook');

            $table->enum('status', ['active', 'deactive', 'maintenance'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
