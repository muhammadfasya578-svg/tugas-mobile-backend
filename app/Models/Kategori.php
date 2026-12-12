<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'code',
        'nama_kategori',
        'deskripsi'
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
