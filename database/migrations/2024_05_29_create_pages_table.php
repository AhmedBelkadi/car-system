<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // about, contact, services
            $table->string('title');
            $table->string('banner_title')->nullable();
            $table->text('banner_description')->nullable();
            $table->text('main_content')->nullable();
            $table->json('sections')->nullable(); // Store structured content sections
            $table->json('contact_info')->nullable(); // Store contact information
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pages');
    }
}; 