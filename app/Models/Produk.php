<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    // Daftarkan semua kolom sesuai migration lo tadi
    protected $fillable = [
        'kategori_id', 
        'nama_produk', 
        'harga', 
        'stok', 
        'satuan', 
        'deskripsi', 
        'foto', 
        'is_active'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}