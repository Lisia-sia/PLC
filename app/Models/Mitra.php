<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $fillable = [
        'nama_instansi',
        'nama_penanggung_jawab',
        'email',
        'no_hp',
        'alamat',
        'bidang_kerjasama',
        'proposal',
        'status',
        'catatan'
    ];
}