<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suplaer extends Model
{
    protected $fillable = [
        'code',
        'nama_suplaer',
        'no_hp',
        'email',
        'alamat'
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
