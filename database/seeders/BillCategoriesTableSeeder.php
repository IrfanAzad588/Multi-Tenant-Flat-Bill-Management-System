<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bill_categories')->insert([
            ['id' => 1, 'name' => 'Gas bill', 'owner_id' => 2, 'created_at' => '2025-09-26 14:14:42', 'updated_at' => '2025-09-26 14:14:42'],
            ['id' => 3, 'name' => 'Water Bill', 'owner_id' => 2, 'created_at' => '2025-09-27 05:15:57', 'updated_at' => '2025-09-27 05:15:57'],
            ['id' => 4, 'name' => 'Utility Charges', 'owner_id' => 2, 'created_at' => '2025-09-27 05:28:20', 'updated_at' => '2025-09-27 05:28:20'],
            ['id' => 5, 'name' => 'Electricity', 'owner_id' => 2, 'created_at' => '2025-09-27 05:28:32', 'updated_at' => '2025-09-27 05:28:32'],
        ]);
    }
}
