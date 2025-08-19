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
        Schema::create('service_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Fuel', 'Maintenance']);
            $table->date('date');
            $table->unsignedBigInteger('vehicle_id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->longText('issues')->nullable();
            $table->enum('fuelType', ['Diesel', 'Petrol'])->nullable();
            $table->decimal('quantity', 10, 2)->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('place');
            $table->string('doneBy');
            $table->longText('opinion')->nullable();
            $table->string('supervisorcomments')->nullable();
            $table->string('admincomments')->nullable();
            $table->string('busmangercomments')->nullable();
            $table->string('invoice')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_logs');
    }
};
