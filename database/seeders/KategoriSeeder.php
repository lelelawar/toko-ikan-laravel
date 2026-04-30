<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kategori' => 'Ikan',                  'deskripsi' => 'Berbagai jenis ikan hias'],
            ['nama_kategori' => 'Makanan Ikan',           'deskripsi' => 'Pakan ikan berkualitas'],
            ['nama_kategori' => 'Perlengkapan Aquarium',  'deskripsi' => 'Filter, pompa, lampu dll'],
            ['nama_kategori' => 'Hiasan Aquarium',        'deskripsi' => 'Dekorasi dan tanaman'],
        ];

        foreach ($data as $item) {
            DB::table('kategori')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}