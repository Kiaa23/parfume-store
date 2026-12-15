
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data Brand
        DB::table('brand')->updateOrInsert(
            ['id_brand' => 1],
            [
                'nama_brand' => 'Aroma Nusantara',
                'logo' => 'aroma-nusantara.png',
                'deskripsi' => 'Brand parfum contoh',
            ]
        );

        // Data Kategori
        DB::table('kategori')->updateOrInsert(
            ['id_kategori' => 1],
            [
                'nama_kategori' => 'Eau de Parfum',
                'deskripsi' => 'Parfum dengan konsentrasi Eau de Parfum',
            ]
        );

        // Data Produk
        DB::table('produk')->updateOrInsert(
            ['id_produk' => 1],
            [
                'id_brand' => 1,
                'id_kategori' => 1,
                'nama_produk' => 'Floral Bloom',
                'deskripsi' => 'Parfum dengan aroma floral dan segar',
                'harga' => 150000,
                'stok' => 19,
                'gambar' => 'floral-bloom.jpg',
                'status' => 'aktif',
            ]
        );
    }
}
