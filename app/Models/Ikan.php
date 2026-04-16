<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ikan extends Model
{
    protected $table = 'ikan';

    protected $fillable = [
        'nama_ikan', 'jenis', 'harga', 'stok',
        'satuan', 'deskripsi', 'foto', 'is_active',
    ];

    public function transaksiDetail()
    {
        return $this->hasMany(TransaksiDetail::class, 'ikan_id');
    }
}