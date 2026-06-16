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
        Schema::table('packages', function (Blueprint $table) {
            $table->string('airline')->nullable();
            $table->integer('total_seat')->nullable();
            $table->integer('available_seat')->nullable();
            $table->dateTime('manasik_schedule')->nullable();
            
            $table->date('departure_date')->nullable();
            $table->string('departure_route')->nullable();
            $table->string('departure_flight_code')->nullable();
            
            $table->date('return_date')->nullable();
            $table->string('return_route')->nullable();
            $table->string('return_flight_code')->nullable();
            
            $table->decimal('price_quad', 15, 2)->nullable();
            $table->decimal('price_triple', 15, 2)->nullable();
            $table->decimal('price_double', 15, 2)->nullable();
            $table->decimal('price_single', 15, 2)->nullable();
            $table->decimal('price_infant', 15, 2)->nullable();
            
            $table->string('hotel_madinah')->nullable();
            $table->string('hotel_makkah')->nullable();
            $table->string('hotel_transit')->nullable();
            $table->string('package_category')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'airline', 'total_seat', 'available_seat', 'manasik_schedule',
                'departure_date', 'departure_route', 'departure_flight_code',
                'return_date', 'return_route', 'return_flight_code',
                'price_quad', 'price_triple', 'price_double', 'price_single', 'price_infant',
                'hotel_madinah', 'hotel_makkah', 'hotel_transit', 'package_category'
            ]);
        });
    }
};
