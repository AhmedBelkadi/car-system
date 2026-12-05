<?php

namespace Database\Migrations;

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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->text('description');
            $table->string('license_plate')->unique();
            $table->enum('status', ['available', 'reserved', 'rented', 'maintenance']);
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->string('color');
            $table->decimal('daily_rate', 10, 2);
            $table->integer('year');
            $table->integer('mileage');
            $table->string('transmission');
            $table->string('fuel_type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
}; 