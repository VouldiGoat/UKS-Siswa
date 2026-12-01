<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Obat;

class UKSSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // DATA SISWA
        $siswas = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567890',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567891',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567892',
            ],
        ];

        foreach ($siswas as $siswa) {
            Siswa::updateOrCreate(
                [
                    'nama' => $siswa['nama'],
                    'kelas' => $siswa['kelas'],
                ],
                $siswa
            );
        }


        // =========================
        // DATA OBAT

        $obats = [
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => null,
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => null,
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => null,
            ],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(
                [
                    'nama_obat' => $obat['nama_obat'],
                ],
                $obat
            );
        }
    }
}
