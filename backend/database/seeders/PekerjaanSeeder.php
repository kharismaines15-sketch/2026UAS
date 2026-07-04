<?php

namespace Database\Seeders;

use App\Models\Pekerjaan;
use Illuminate\Database\Seeder;

class PekerjaanSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'Pegawai Negeri',
            'Karyawan Swasta',
            'Wiraswasta',
            'Petani',
            'Pelajar/Mahasiswa',
            'Ibu Rumah Tangga',
            'Tidak Bekerja',
        ];

        foreach ($daftar as $nama) {
            Pekerjaan::firstOrCreate(['nama' => $nama]);
        }
    }
}