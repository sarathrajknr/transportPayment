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
        Schema::create('students_transports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('adm_no')->unique();
            $table->string('branch');
            $table->unsignedBigInteger('bus_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students_transports');
    }
};
