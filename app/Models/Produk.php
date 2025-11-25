<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama_buket', 
        'deskripsi', 
        'harga',
        'kategori',
        'stok',
        'gambar',
    ];

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class);
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    // Accessor untuk rating average
    public function getRatingAttribute()
    {
        return $this->ulasans()->avg('rating') ?: 0;
    }

    // Accessor untuk total ulasan
    public function getTotalUlasanAttribute()
    {
        return $this->ulasans()->count();
    }
}
