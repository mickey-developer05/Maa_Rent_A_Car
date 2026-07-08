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

            $table->string('booking_number')->nullable();
            $table->dateTime('booking_date')->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_address')->nullable();

            $table->decimal('trip_rent', 15, 2)->nullable();
            $table->string('payment_status')->nullable();
            $table->string('payment_method')->nullable();

            $table->string('agent_name')->nullable();
            $table->string('agent_phone')->nullable();
            $table->decimal('agent_commission', 15, 2)->nullable();

            $table->string('vendor_name')->nullable();
            $table->text('vendor_vehicle_info')->nullable();
            $table->string('vendor_number_plate')->nullable();
            $table->string('vendor_driver_number')->nullable();
            $table->decimal('vendor_cost', 15, 2)->nullable();

            $table->text('pickup_location')->nullable();
            $table->dateTime('pickup_time')->nullable();
            $table->text('drop_location')->nullable();
            $table->dateTime('drop_time')->nullable();
            $table->text('trip_notes')->nullable();

            $table->timestamps();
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
