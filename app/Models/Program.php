<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_program',
        'slug',
        'deskripsi',
        'tujuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'target_relawan',
        'terdaftar_relawan',
        'status',
        'gambar'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function volunteers()
    {
        return $this->hasMany(Volunteer::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($program) {
            $program->slug = Str::slug($program->nama_program);
        });
    }
}