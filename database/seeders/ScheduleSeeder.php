<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $package1 = DB::table('packages')->where('name', 'Paket Umrah Reguler 9 Hari')->first();
        $package2 = DB::table('packages')->where('name', 'Paket Umrah Plus Turki 12 Hari')->first();

        if ($package1) {
            DB::table('schedules')->insertOrIgnore([
                [
                    'id' => 1,
                    'package_id' => $package1->id,
                    'departure_date' => Carbon::now()->addMonth()->startOfMonth()->addDays(9)->toDateString(),
                    'duration_days' => 9,
                    'total_seats' => 45,
                    'available_seats' => 45,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            ]);
        }

        if ($package2) {
            DB::table('schedules')->insertOrIgnore([
                [
                    'id' => 2,
                    'package_id' => $package2->id,
                    'departure_date' => Carbon::now()->addMonth()->startOfMonth()->addDays(14)->toDateString(),
                    'duration_days' => 12,
                    'total_seats' => 45,
                    'available_seats' => 45,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]
            ]);
        }
    }
}
