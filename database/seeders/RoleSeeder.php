<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = [
            [
                'nama' => 'Administrator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Manajemen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('role')->insert($role);
    }
}
