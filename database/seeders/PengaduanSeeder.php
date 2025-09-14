<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengaduan;

class PengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengaduan::create([   
        'id_pengaduan' => 'P001',
        'nik' => '1234567890123456',
        'isi_laporan' => 'Laporan pertama',
        'status' => '0',
        'tgl_pengaduan' => now()->toDateString(),
        'foto' => null,
        ]);
    }
}
