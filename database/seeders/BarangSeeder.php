<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('barangs')->insert([
            [
                'kode_barang' => 'LP001',
                'nama_barang' => 'Laptop Dell Latitude 5420',
                'kategori_id' => 1,
                'lokasi_id' => 4,
                'jumlah' => 10,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2023-01-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'PJ001',
                'nama_barang' => 'Proyektor Epson EB-X400',
                'kategori_id' => 1,
                'lokasi_id' => 1,
                'jumlah' => 5,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2022-11-23',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'KM001',
                'nama_barang' => 'Meja Rapat Kayu Jati',
                'kategori_id' => 2,
                'lokasi_id' => 1,
                'jumlah' => 2,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2021-06-12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'WB001',
                'nama_barang' => 'Whiteboard Magnit',
                'kategori_id' => 3,
                'lokasi_id' => 3,
                'jumlah' => 4,
                'satuan' => 'Unit',
                'kondisi' => 'Baik',
                'tanggal_pengadaan' => '2024-01-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

