<?php

namespace Database\Seeders;

use App\Models\Keluarga;
use Illuminate\Database\Seeder;

class KeluargaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['3201010000000001', 'Budi Santoso',  'Jl. Merdeka No.1'],
            ['3201010000000002', 'Ahmad Fauzi',   'Jl. Diponegoro No.10'],
            ['3201010000000003', 'Eko Prasetyo',  'Jl. Pemuda No.15'],
            ['3201010000000004', 'Gunawan Hadi',  'Jl. Sam Ratulangi No.3'],
            ['3201010000000005', 'Irwan Saputra', 'Jl. Gatot Subroto No.4'],
            ['3201010000000006', 'Lutfi Hakim',   'Jl. Pajajaran No.6'],
        ];

       foreach ($data as $row) {
    Keluarga::firstOrCreate(
        ['no_kk' => $row[0]],
        [
            'kepala_keluarga' => $row[1],
            'alamat'          => $row[2],
        ]
    );
}
    }
}
