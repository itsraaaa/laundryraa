<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model untuk mengelola transaksi laundry
class Transaksi extends Model
{
    // Nama tabel database
    protected $table = 'transaksis';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_pelanggan',
        'no_hp',
        'layanan_id',
        'berat',
        'total_harga',
        'status',
    ];

    // Setiap transaksi memiliki satu layanan
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }
}
