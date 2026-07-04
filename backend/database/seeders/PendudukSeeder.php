<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use Illuminate\Database\Seeder;

class PendudukSeeder extends Seeder
{
    public function run(): void
    {
        $penduduks = [
            ['nik' => '3276010101900001', 'nama' => 'Budi Santoso',    'tempat_lahir' => 'Jakarta',  'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Merdeka No.1',        'agama' => 'Islam',   'pekerjaan_id' => 1, 'keluarga_id' => 1, 'foto' => 'foto_penduduk/1illrGh37G5DlmPBTOn9tzp26jeucZypWV3UvBRX.jpg'],
            ['nik' => '3276010202910002', 'nama' => 'Siti Aminah',     'tempat_lahir' => 'Depok',    'tanggal_lahir' => '1991-02-02', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Merdeka No.1',        'agama' => 'Islam',   'pekerjaan_id' => 6, 'keluarga_id' => 1, 'foto' => 'foto_penduduk/24kHLmVXGwLvRdLHd96zZ2MRQ0W0jzVhZTJLOU9a.jpg'],
            ['nik' => '3276010303880003', 'nama' => 'Agus Wijaya',     'tempat_lahir' => 'Bogor',    'tanggal_lahir' => '1988-03-03', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Diponegoro No.10',    'agama' => 'Islam',   'pekerjaan_id' => 3, 'keluarga_id' => 2, 'foto' => 'foto_penduduk/BUX6fQrfr5Qg3N8HNP8hjC8M0ajdGewIxHRi79Ub.jpg'],
            ['nik' => '3276010404950004', 'nama' => 'Dewi Lestari',    'tempat_lahir' => 'Bandung',  'tanggal_lahir' => '1995-04-04', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Diponegoro No.10',    'agama' => 'Kristen', 'pekerjaan_id' => 5, 'keluarga_id' => 2, 'foto' => 'foto_penduduk/CASSKrIcfiKXt6kJDRdw1EyvDrN7SqPyW5eGC0cf.jpg'],
            ['nik' => '3276010505870005', 'nama' => 'Rudi Hartono',    'tempat_lahir' => 'Jakarta',  'tanggal_lahir' => '1987-05-05', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Pemuda No.15',        'agama' => 'Islam',   'pekerjaan_id' => 2, 'keluarga_id' => 3, 'foto' => 'foto_penduduk/CUL1xyJ2HLxtMPxELt67C6ujPNusKXZ6An9YYCUa.jpg'],
            ['nik' => '3276010606930006', 'nama' => 'Rina Marlina',    'tempat_lahir' => 'Depok',    'tanggal_lahir' => '1993-06-06', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Pemuda No.15',        'agama' => 'Islam',   'pekerjaan_id' => 6, 'keluarga_id' => 3, 'foto' => 'foto_penduduk/HRuheFerfmyVdwCR22c4ZIMN2hbSBVHrTS6qnTaJ.jpg'],
            ['nik' => '3276010707890007', 'nama' => 'Joko Susilo',     'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '1989-07-07', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Sam Ratulangi No.3',  'agama' => 'Islam',   'pekerjaan_id' => 1, 'keluarga_id' => 4, 'foto' => 'foto_penduduk/LXHF966O2cT28y8vggw0IuoLStFsS2lWPZXHwu0n.jpg'],
            ['nik' => '3276010808960008', 'nama' => 'Fitri Handayani', 'tempat_lahir' => 'Depok',    'tanggal_lahir' => '1996-08-08', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Sam Ratulangi No.3',  'agama' => 'Islam',   'pekerjaan_id' => 5, 'keluarga_id' => 4, 'foto' => 'foto_penduduk/LsAS9VTUy1Og43OBwsehHnru8vn1fifxivySXGbX.jpg'],
            ['nik' => '3276010909850009', 'nama' => 'Hendra Gunawan',  'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '1985-09-09', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Gatot Subroto No.4',  'agama' => 'Katolik', 'pekerjaan_id' => 3, 'keluarga_id' => 5, 'foto' => 'foto_penduduk/PDKR18Hv7wkjRUrIlozFDIOMyfffYF1kAbtMdDEP.jpg'],
            ['nik' => '3276011010940010', 'nama' => 'Maya Sari',       'tempat_lahir' => 'Jakarta',  'tanggal_lahir' => '1994-10-10', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Gatot Subroto No.4',  'agama' => 'Hindu',   'pekerjaan_id' => 4, 'keluarga_id' => 5, 'foto' => 'foto_penduduk/cGgESQNMcGldQKYozkyAOXmBjz2yEqlWJGjojlV1.jpg'],
            ['nik' => '3276011111920011', 'nama' => 'Andi Prasetyo',   'tempat_lahir' => 'Depok',    'tanggal_lahir' => '1992-11-11', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Pajajaran No.6',      'agama' => 'Islam',   'pekerjaan_id' => 5, 'keluarga_id' => 6, 'foto' => 'foto_penduduk/fgawgfo6GtpK5Y7aXFQN6quy9UuSvgbQ68sQRsJq.jpg'],
            ['nik' => '3276011212910012', 'nama' => 'Lina Kusuma',     'tempat_lahir' => 'Bogor',    'tanggal_lahir' => '1991-12-12', 'jenis_kelamin' => 'P', 'alamat' => 'Jl. Pajajaran No.6',      'agama' => 'Buddha',  'pekerjaan_id' => 6, 'keluarga_id' => 6, 'foto' => 'foto_penduduk/gJ4HfZObxBPB09Fl7UMRoWLHd8t5V9oQ8FRYV0qO.jpg'],
            ['nik' => '3276011313880013', 'nama' => 'Doni Saputra',    'tempat_lahir' => 'Jakarta',  'tanggal_lahir' => '1988-01-13', 'jenis_kelamin' => 'L', 'alamat' => 'Jl. Merdeka No.1',        'agama' => 'Islam',   'pekerjaan_id' => 7, 'keluarga_id' => 1, 'foto' => 'foto_penduduk/ltGfNYY5NVLtSjnq96rL4qMWPrbpTfKn9bbjfIyf.jpg'],
        ];

        foreach ($penduduks as $p) {
            Penduduk::firstOrCreate(['nik' => $p['nik']], $p);
        }
    }
}