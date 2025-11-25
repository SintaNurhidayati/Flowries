<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'metode_pembayaran',
        'total_pembayaran',
        'status',
        'bukti_pembayaran',
        'pembayaran_id',
        'user_id',
        'produk_id',
        'rating',
        'komentar',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // Scope untuk status tertentu
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Accessor untuk status badge color
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'selesai' => 'green',
            'diproses' => 'blue',
            'dibatalkan' => 'red',
            default => 'yellow'
        };
    }
}
