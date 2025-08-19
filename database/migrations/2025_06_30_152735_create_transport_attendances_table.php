<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transport_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('bus_id')->nullable();
            $table->date('date');
            $table->string('status')->default('present');
            $table->time('time')->nullable();
            $table->boolean('finalized')->default(false);
            $table->timestamps();
            

            // Foreign key constraint
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students_transport')
                  ->onDelete('cascade');

            // Unique constraint
            $table->unique(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_attendances');
    }
};
