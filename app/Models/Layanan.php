<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model untuk mengelola data layanan laundry
class Layanan extends Model
{
    // Nama tabel database
    protected $table = 'layanans';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_layanan',
        'harga_per_kg',
        'estimasi',
    ];

    // Satu layanan dapat memiliki banyak transaksi
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'layanan_id');
    }
}
