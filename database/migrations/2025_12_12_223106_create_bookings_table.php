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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();


            $table->unsignedBigInteger('apartment_id');
            $table->unsignedBigInteger('user_id')->nullable(); 

            $table->string('guest_name')->nullable()->comment('Nullable if user_id is null');
            $table->string('guest_email')->nullable();
            $table->string('guest_phone')->nullable();
            $table->string('invoice_number')->unique();
            $table->enum('calling_status', ['pending', 'in_progress', 'called'])->default('pending');
            $table->date('check_in_date');
            $table->date('check_out_date');


            $table->decimal('base_price', 10, 2)->comment('Snapshot of price_per_night at time of booking');
            $table->decimal('tax', 10, 2)->default(0.00);
            $table->decimal('total_price', 10, 2);


            $table->enum('status', [
                'pending',
                'approved',
                'cancelled',
                'completed',
                'unavailable',
                'no_show'
            ])->default('pending');


            $table->text('messege')->nullable()->comment('Special requests');

            $table->timestamps();
            $table->softDeletes();


            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
