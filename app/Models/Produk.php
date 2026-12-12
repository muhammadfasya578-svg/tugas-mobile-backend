<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'code',
        'nama_produk',
        'deskripsi',
        'harga',
        'kategori_id',
        'suplaer_id'
    ];
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function suplaer()
    {
        return $this->belongsTo(Suplaer::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
