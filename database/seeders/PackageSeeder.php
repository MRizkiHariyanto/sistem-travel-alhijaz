<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('packages')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'Paket Umrah Reguler 9 Hari',
                'description' => 'Fasilitas Hotel Bintang 4, Pesawat Saudia Airlines Direct Madinah',
                'base_price' => 25000000,
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'name' => 'Paket Umrah Plus Turki 12 Hari',
                'description' => 'Fasilitas Hotel Bintang 5, Termasuk city tour Cappadocia',
                'base_price' => 35000000,
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
