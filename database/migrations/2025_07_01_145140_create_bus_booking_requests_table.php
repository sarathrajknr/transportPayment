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
        Schema::create('bus_booking_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id'); // user_id of student
            $table->unsignedBigInteger('route_id');
            $table->unsignedBigInteger('boarding_point_id');
            $table->decimal('fee', 8, 2);
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
            $table->foreign('boarding_point_id')->references('id')->on('boarding_points')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_booking_requests');
    }
};
