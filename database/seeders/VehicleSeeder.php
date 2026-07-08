<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::create([
            'category_id'          => Category::where('title', 'Economy')->first()->id,
            'brand'                => 'Toyota',
            'model'                => 'Corolla',
            'year'                 => '2021',
            'license_plate'        => 'ABC1234',
            'color'                => 'White',
            'seating_capacity'     => 5,
            'rental_price_per_day' => 50.00,
            'status'               => 'available',
            'availability'         => true,
            'transmission'         => 'manual',
            'fuel_type'            => 'Gasoline',
            'location'             => 'Downtown Lot',
            'features'             => json_encode(['air_conditioning' => true, 'gps' => true]),
            'last_service_date'    => Carbon::parse('2024-09-15'),
            'rental_conditions'    => 'Minimum rental period: 1 day',
        ]);

        Vehicle::create([
            'category_id'          => Category::where('title', 'Compact')->first()->id,
            'brand'                => 'Honda',
            'model'                => 'Civic',
            'year'                 => '2020',
            'license_plate'        => 'DEF5678',
            'color'                => 'Black',
            'seating_capacity'     => 5,
            'rental_price_per_day' => 55.00,
            'status'               => 'rented',
            'availability'         => false,
            'transmission'         => 'auto',
            'fuel_type'            => 'Diesel',
            'location'             => 'Airport Lot',
            'features'             => json_encode(['air_conditioning' => true, 'child_seat' => false]),
            'last_service_date'    => Carbon::parse('2024-08-10'),
            'rental_conditions'    => 'Minimum rental period: 2 days',
        ]);
    }
}
