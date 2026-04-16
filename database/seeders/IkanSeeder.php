<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IkanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_ikan' => 'Ikan Mas',      'jenis' => 'Air Tawar', 'harga' => 15000,  'stok' => 50,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Lele',     'jenis' => 'Air Tawar', 'harga' => 12000,  'stok' => 80,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Nila',     'jenis' => 'Air Tawar', 'harga' => 18000,  'stok' => 60,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Koi',      'jenis' => 'Hias',      'harga' => 75000,  'stok' => 20,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Cupang',   'jenis' => 'Hias',      'harga' => 25000,  'stok' => 35,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Gurame',   'jenis' => 'Air Tawar', 'harga' => 35000,  'stok' => 40,  'satuan' => 'ekor'],
            ['nama_ikan' => 'Ikan Kakap',    'jenis' => 'Air Laut',  'harga' => 55000,  'stok' => 25,  'satuan' => 'kg'],
            ['nama_ikan' => 'Ikan Baronang', 'jenis' => 'Air Laut',  'harga' => 45000,  'stok' => 30,  'satuan' => 'kg'],
        ];

        foreach ($data as $item) {
            DB::table('ikan')->insert(array_merge($item, [
                'deskripsi'  => null,
                'foto'       => null,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}