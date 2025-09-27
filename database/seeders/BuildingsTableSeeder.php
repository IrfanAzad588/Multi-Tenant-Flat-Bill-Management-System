<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('buildings')->insert([
            [
                'id' => 1,
                'name' => 'Building 1',
                'owner_id' => 2,
                'address' => 'Malibagh',
                'created_at' => '2025-09-26 10:42:26',
                'updated_at' => '2025-09-26 10:42:26',
            ],
            [
                'id' => 3,
                'name' => 'Building 2',
                'owner_id' => 11,
                'address' => 'khilgaon',
                'created_at' => '2025-09-27 02:55:26',
                'updated_at' => '2025-09-27 02:55:26',
            ],
        ]);
    }
}
