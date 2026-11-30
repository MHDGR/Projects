<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airplanes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company');
            $table->string('model');
            $table->unsignedSmallInteger('manufacture_year');
            $table->unsignedInteger('passenger_capacity');
            $table->enum('status', ['active', 'inactive', 'under_repair'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airplanes');
    }
};
