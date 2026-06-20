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
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
             // Basic Info
            $table->string('name');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Pricing & Capacity
            $table->decimal('price_per_night', 10, 2);
            $table->integer('max_guests')->default(1);
            $table->integer('bedrooms')->default(1);
            $table->decimal('bathrooms', 4, 1)->default(1.0);

            // Size & Stay
            $table->integer('square_feet')->nullable();
            $table->integer('min_stay')->default(1);

            // Status & Featured
            $table->enum('status', ['active', 'inactive', 'under_maintenance'])->default('active');
            $table->enum('is_featured', ['no_featured', 'featured'])->default('no_featured');

            // Geo Location
            $table->decimal('latitude')->nullable();
            $table->decimal('longitude')->nullable();
            $table->string('full_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
