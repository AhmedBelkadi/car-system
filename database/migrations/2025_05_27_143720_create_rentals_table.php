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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('restrict');
            $table->foreignId('car_id')->constrained()->onDelete('restrict');
            $table->foreignId('reservation_id')->nullable()->constrained()->onDelete('restrict');
            $table->enum('source', ['manual', 'reservation'])->default('manual');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('pickup_location')->nullable();
            $table->string('notes')->nullable();
            $table->string('dropoff_location')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->integer('total_days')->nullable();
            $table->enum('status', ['active', 'completed', 'cancelled']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
}; 