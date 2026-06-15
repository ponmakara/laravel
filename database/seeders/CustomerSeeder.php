<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('customers')->insert([
            [
                'name' => 'Makara Pon',
                'email' => 'makara.pon@example.com',
                'phone' => '0800000001',
                'gender' => 'male',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chhaiho Phy',
                'email' => 'chhaiho.phy@example.com',
                'phone' => '0800000002',
                'gender' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chhuy Sokunpanha',
                'email' => 'chhuy.sokunpanha@example.com',
                'phone' => '0800000003',
                'gender' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
