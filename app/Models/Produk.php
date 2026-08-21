<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'stok',
        'harga_produk',
        'foto_produk'
    ];

   public function kategori()
{
    return $this->belongsTo(Kategori::class);
}
}