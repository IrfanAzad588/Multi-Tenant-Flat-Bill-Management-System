<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Irfan',
                'email' => 'irfanazad588500@gmail.com',
                'password' => '$2y$10$6X0.BrEHeHgaw138HnMs.ev9zZQtJjtS.h2aZm9AruFp7iOBar8su',
                'role' => 'admin',
                'created_at' => '2025-09-26 00:31:46',
                'updated_at' => '2025-09-26 00:31:46',
            ],
            [
                'id' => 2,
                'name' => 'Azad',
                'email' => 'azadazadirfan99@gmail.com',
                'password' => '$2y$10$kdOiB1XFEF3.i8E6eIk/L.Q6jgItyZ5ckIReyCoHA50HUqE2/l7Ju',
                'role' => 'owner',
                'created_at' => '2025-09-26 09:34:47',
                'updated_at' => '2025-09-27 05:34:29',
            ],
            [
                'id' => 3,
                'name' => 'Tenant 1',
                'email' => 'tenant1@gmail.com',
                'password' => '$2y$10$.SqbzOkOqb4LmTr1FsglcO2sp4iiExyUrfQIa2H5tFSGZ5V/Mzpp.',
                'role' => 'tenant',
                'created_at' => '2025-09-26 10:44:37',
                'updated_at' => '2025-09-26 10:44:37',
            ],
            [
                'id' => 5,
                'name' => 'Tenant 2',
                'email' => 'tenant2@gmail.com',
                'password' => '$2y$10$uAoYtVKRo18Ol7/Efclmw.9z1tecLrvFs.XZGeNAXnQEHZksOuL5W',
                'role' => 'tenant',
                'created_at' => '2025-09-26 11:04:20',
                'updated_at' => '2025-09-26 11:04:20',
            ],
            [
                'id' => 10,
                'name' => 'owner 1',
                'email' => 'owner1@gmail.com',
                'password' => '$2y$10$Rz2cMwLMQf.ZV2frK0RqAujNTafi53LsELVLxr9xu/jk0aL1UjnTS',
                'role' => 'owner',
                'created_at' => '2025-09-27 02:51:17',
                'updated_at' => '2025-09-27 02:51:17',
            ],
            [
                'id' => 11,
                'name' => 'owner 2',
                'email' => 'owner2@gmail.com',
                'password' => '$2y$10$Dvm7Nb5mNmSs6RIVmryXZe4/yF14wqCattMLIZZQnRK8pvp3Bk7Y.',
                'role' => 'owner',
                'created_at' => '2025-09-27 02:51:46',
                'updated_at' => '2025-09-27 02:51:46',
            ],
            [
                'id' => 12,
                'name' => 'Tenant 5',
                'email' => 'tenant5@gmail.com',
                'password' => null,
                'role' => 'tenant',
                'created_at' => '2025-09-27 03:59:51',
                'updated_at' => '2025-09-27 03:59:51',
            ],
        ]);
    }
}
