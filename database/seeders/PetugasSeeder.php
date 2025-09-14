<?php

namespace Database\Seeders;

use App\Models\Petugas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Petugas::create([
        'nama_petugas' => 'Admin Utama',
        'username' => 'admin',
        'password' => Hash::make('admin123'),
        'telp' => '081234567890',
        'level' => 'admin'
        ]);
    }
}
