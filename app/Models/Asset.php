<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_asset',
        'kategori',
        'jumlah',
        'kondisi',
        'tanggal_perolehan',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
    ];
}