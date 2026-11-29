<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('car_categories')->restrictOnDelete();
            $table->string('brand', 50);
            $table->string('model', 100);
            $table->string('plate_number', 20)->unique();
            $table->year('year');
            $table->enum('transmission', ['Manual', 'Automatic']);
            $table->unsignedTinyInteger('seats');
            $table->decimal('price_per_day', 12, 2);
            $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
            $table->string('image_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
