<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // buat data kategori produk 25
        $produks = [
            ['nama_kategori' => 'Sepatu'],
            ['nama_kategori' => 'Aksesoris'],
            ['nama_kategori' => 'Makanan'],
            ['nama_kategori' => 'Minuman'],
            ['nama_kategori' => 'Snack'],
            ['nama_kategori' => 'Lainnya'],
            ['nama_kategori' => 'Pakaian'],
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Kendaraan'],
            ['nama_kategori' => 'Alat Tulis'],
            ['nama_kategori' => 'Kesehatan'],
            ['nama_kategori' => 'Kecantikan'],
            ['nama_kategori' => 'Olahraga'],
            ['nama_kategori' => 'Hiburan'],
            ['nama_kategori' => 'Mainan'],
            ['nama_kategori' => 'Rumah Tangga'],
        ];

        KategoriProduk::insert($produks);
    }
}
