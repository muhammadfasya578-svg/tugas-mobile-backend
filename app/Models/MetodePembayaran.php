<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $fillable = [
        'code',
        'nama_bank',
        'no_rekening',
        'nama_metode'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
