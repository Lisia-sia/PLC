<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $fillable = [
        'tipe_donasi',
        'nama_donatur',
        'email',
        'no_hp',
        'jumlah',
        'bukti_transfer',
        'status',
        'pesan',
        'metode_pembayaran',
        'nama_barang',
        'jumlah_barang',
        'satuan_barang',
        'deskripsi_barang'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];
}