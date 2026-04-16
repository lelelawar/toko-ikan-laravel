<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    protected $table = 'transaksi_detail';

    protected $fillable = [
        'transaksi_id', 'ikan_id', 'jumlah',
        'harga_satuan', 'subtotal',
    ];

    public function ikan()
    {
        return $this->belongsTo(Ikan::class, 'ikan_id');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }
}