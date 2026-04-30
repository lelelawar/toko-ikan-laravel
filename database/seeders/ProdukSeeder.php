<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kategori_id' => 1, 'nama_produk' => 'Ikan Cupang',    'harga' => 25000,  'stok' => 35, 'satuan' => 'ekor'],
            ['kategori_id' => 1, 'nama_produk' => 'Ikan Koi',       'harga' => 75000,  'stok' => 20, 'satuan' => 'ekor'],
            ['kategori_id' => 1, 'nama_produk' => 'Ikan Mas Koki',  'harga' => 30000,  'stok' => 40, 'satuan' => 'ekor'],
            ['kategori_id' => 1, 'nama_produk' => 'Ikan Arwana',    'harga' => 500000, 'stok' => 5,  'satuan' => 'ekor'],
            ['kategori_id' => 2, 'nama_produk' => 'Pelet Ikan',     'harga' => 15000,  'stok' => 100,'satuan' => 'pack'],
            ['kategori_id' => 2, 'nama_produk' => 'Cacing Beku',    'harga' => 10000,  'stok' => 50, 'satuan' => 'pack'],
            ['kategori_id' => 3, 'nama_produk' => 'Filter Aquarium','harga' => 85000,  'stok' => 15, 'satuan' => 'pcs'],
            ['kategori_id' => 3, 'nama_produk' => 'Pompa Udara',    'harga' => 45000,  'stok' => 20, 'satuan' => 'pcs'],
            ['kategori_id' => 4, 'nama_produk' => 'Batu Hias',      'harga' => 20000,  'stok' => 30, 'satuan' => 'pcs'],
            ['kategori_id' => 4, 'nama_produk' => 'Tanaman Air',    'harga' => 12000,  'stok' => 25, 'satuan' => 'pot'],
        ];

        foreach ($data as $item) {
            DB::table('produk')->insert(array_merge($item, [
                'deskripsi'  => null,
                'foto'       => null,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}