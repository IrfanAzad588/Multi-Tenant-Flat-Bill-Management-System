<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tenants')->insert([
            ['id' => 1, 'user_id' => 5, 'building_id' => 1, 'contact' => null, 'created_at' => '2025-09-26 11:04:20', 'updated_at' => '2025-09-26 11:04:20'],
            ['id' => 3, 'user_id' => 12, 'building_id' => 3, 'contact' => null, 'created_at' => '2025-09-27 03:59:51', 'updated_at' => '2025-09-27 03:59:51'],
        ]);
    }
}
