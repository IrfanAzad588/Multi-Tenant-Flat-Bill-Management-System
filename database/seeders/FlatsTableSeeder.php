<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlatsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('flats')->insert([
            [
                'id' => 1,
                'building_id' => 1,
                'flat_number' => 'F-1',
                'owner_name' => 'F-1 owner',
                'owner_contact' => '01710000000',
                'owner_email' => 'owner1@gmail.com',
                'created_at' => '2025-09-26 13:01:22',
                'updated_at' => '2025-09-26 13:01:22',
            ],
            [
                'id' => 3,
                'building_id' => 1,
                'flat_number' => 'Flat 2',
                'owner_name' => 'Irfan Azad',
                'owner_contact' => '01720000000',
                'owner_email' => 'irfanlamptechs@gmail.com',
                'created_at' => '2025-09-27 04:41:03',
                'updated_at' => '2025-09-27 04:41:03',
            ],
        ]);
    }
}
