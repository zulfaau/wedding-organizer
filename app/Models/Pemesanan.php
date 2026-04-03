<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Menambahkan casting tanggal_acara menjadi Carbon
    protected $casts = [
        'tanggal_acara' => 'datetime',
    ];

    public function paket()
    {
        return $this->belongsTo(\App\Models\Katalog::class, 'id_paket');
    }
}
