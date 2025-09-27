<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BillsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bills')->insert([
            ['id' => 1, 'flat_id' => 1, 'category_id' => 1, 'month' => '2025-09-16', 'amount' => 600.00, 'paid_amount' => 600.00, 'due_amount' => 0.00, 'status' => 'paid', 'notes' => 'gass bill', 'created_at' => '2025-09-27 00:42:25', 'updated_at' => '2025-09-27 00:52:10'],
            ['id' => 2, 'flat_id' => 3, 'category_id' => 3, 'month' => '2025-09-27', 'amount' => 5000.00, 'paid_amount' => 0.00, 'due_amount' => 5000.00, 'status' => 'unpaid', 'notes' => 'Water bill details', 'created_at' => '2025-09-27 06:02:08', 'updated_at' => '2025-09-27 06:02:08'],
            ['id' => 3, 'flat_id' => 3, 'category_id' => 5, 'month' => '2025-09-11', 'amount' => 800.00, 'paid_amount' => 0.00, 'due_amount' => 800.00, 'status' => 'unpaid', 'notes' => 'note', 'created_at' => '2025-09-27 06:13:31', 'updated_at' => '2025-09-27 06:13:31'],
            ['id' => 4, 'flat_id' => 3, 'category_id' => 1, 'month' => '2025-09-19', 'amount' => 700.00, 'paid_amount' => 0.00, 'due_amount' => 700.00, 'status' => 'unpaid', 'notes' => 'note', 'created_at' => '2025-09-27 06:14:53', 'updated_at' => '2025-09-27 06:14:53'],
            ['id' => 5, 'flat_id' => 3, 'category_id' => 1, 'month' => '2025-09-30', 'amount' => 900.00, 'paid_amount' => 900.00, 'due_amount' => 0.00, 'status' => 'paid', 'notes' => 'note 1', 'created_at' => '2025-09-27 06:22:58', 'updated_at' => '2025-09-27 06:28:56'],
            ['id' => 6, 'flat_id' => 3, 'category_id' => 3, 'month' => '2025-09-26', 'amount' => 500.00, 'paid_amount' => 500.00, 'due_amount' => 0.00, 'status' => 'paid', 'notes' => 'Payment Success', 'created_at' => '2025-09-27 06:24:11', 'updated_at' => '2025-09-27 06:24:11'],
            ['id' => 7, 'flat_id' => 3, 'category_id' => 3, 'month' => '2025-09-19', 'amount' => 500.00, 'paid_amount' => 500.00, 'due_amount' => 0.00, 'status' => 'paid', 'notes' => 'note', 'created_at' => '2025-09-27 06:26:50', 'updated_at' => '2025-09-27 06:26:50'],
        ]);
    }
}
