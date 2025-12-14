<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            // ===== SEPatu (ID 42) =====
            [
                'nama_produk' => 'Sepatu Sneakers Hitam',
                'deskripsi_produk' => 'Sneakers hitam cocok untuk aktivitas sehari-hari.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Lari Merah',
                'deskripsi_produk' => 'Sepatu lari ringan dan nyaman untuk olahraga.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Boot Pria',
                'deskripsi_produk' => 'Boot kulit untuk tampilan formal dan kasual.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Wanita Flat',
                'deskripsi_produk' => 'Sepatu wanita ringan dan nyaman.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Sandal Gunung',
                'deskripsi_produk' => 'Cocok untuk kegiatan outdoor.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Anak Sekolah',
                'deskripsi_produk' => 'Sepatu sekolah awet dan nyaman.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Futsal',
                'deskripsi_produk' => 'Sepatu futsal grip kuat di lapangan indoor.',
                'kategori_produk_id' => 42
            ],
            [
                'nama_produk' => 'Sepatu Pantofel',
                'deskripsi_produk' => 'Cocok untuk acara resmi dan kantor.',
                'kategori_produk_id' => 42
            ],

            // ===== AKSESORIS (ID 43) =====
            [
                'nama_produk' => 'Topi Baseball',
                'deskripsi_produk' => 'Topi gaya sporty dan kasual.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Jam Tangan Kulit',
                'deskripsi_produk' => 'Jam tangan dengan tali kulit elegan.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Dompet Kulit',
                'deskripsi_produk' => 'Dompet berbahan kulit asli.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Kacamata Hitam',
                'deskripsi_produk' => 'Melindungi mata dari sinar matahari.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Ikat Pinggang Kulit',
                'deskripsi_produk' => 'Ikat pinggang tahan lama.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Gelang Pria',
                'deskripsi_produk' => 'Aksesoris gaya maskulin.',
                'kategori_produk_id' => 43
            ],
            [
                'nama_produk' => 'Kalung Fashion',
                'deskripsi_produk' => 'Cocok untuk gaya casual.',
                'kategori_produk_id' => 43
            ],
        ];

        foreach ($data as $item) {
            \App\Models\Produk::create($item);
        }
    }
}
