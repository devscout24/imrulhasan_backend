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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();

            $table->string('image');
            $table->enum('banner_type', [
    'home_banner',
    'menu',
    'apartments',
    'apartment_listing',
    'saved_property',
    'inquiry_page',
    'about_page',
    'about_us',
    'faq',
    'faq_page',
    'terms',
    'policy',
])->default('home_banner');

        $table->string('title')->nullable();
        $table->text('short_description')->nullable();
        $table->softDeletes();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
