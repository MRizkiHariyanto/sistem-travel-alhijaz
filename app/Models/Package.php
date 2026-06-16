<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'duration',
        'image',
        'description',
        'base_price',
        'is_active',
        'airline',
        'total_seat',
        'available_seat',
        'manasik_schedule',
        'departure_date',
        'departure_route',
        'departure_flight_code',
        'return_date',
        'return_route',
        'return_flight_code',
        'price_quad',
        'price_triple',
        'price_double',
        'price_single',
        'price_infant',
        'hotel_madinah',
        'hotel_makkah',
        'hotel_transit',
        'package_category',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

}
