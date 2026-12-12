<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'code',
        'produk_id',
        'metode_pembayaran_id',
        'jumlah',
        'total_harga',
        'dibayar',
        'kembalian',
        'catatan'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function metodePembayaran()
    {
        return $this->belongsTo(MetodePembayaran::class);
    }
}
