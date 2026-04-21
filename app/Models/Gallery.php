<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'foto',
        'deskripsi',
        'program_id',
        'urutan'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}