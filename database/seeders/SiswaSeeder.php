<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswa = [
            [
                'nama' => 'Budi Hartono',
                'kelas' => 'XI TJAT 1',
                'nis' => '202507001',
                'password' => Hash::make('Skomda1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Gunawan Setiawan',
                'kelas' => 'XI TJAT 1',
                'nis' => '202507002',
                'password' => Hash::make('Skomda1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Muhammad Naufal Rafa Al As\'ad',
                'kelas' => 'XI SIJA 2',
                'nis' => '202507003',
                'password' => Hash::make('Skomda1234'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('siswa')->insert($siswa);
    }
}
