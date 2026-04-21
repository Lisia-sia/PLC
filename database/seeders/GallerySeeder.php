<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run()
    {
        $galleries = [
            [
                'judul' => 'Bersih Pantai 2026',
                'foto' => 'uploads/gallery/bersih-pantai.jpg',
                'deskripsi' => 'Kegiatan bersih pantai bersama 100+ relawan',
                'program_id' => null,
                'urutan' => 1,
            ],
            [
                'judul' => 'Penanaman Mangrove',
                'foto' => 'uploads/gallery/mangrove.jpg',
                'deskripsi' => 'Penanaman 500 bibit mangrove di pesisir',
                'program_id' => null,
                'urutan' => 2,
            ],
            [
                'judul' => 'Edukasi Sekolah',
                'foto' => 'uploads/gallery/edukasi-sekolah.jpg',
                'deskripsi' => 'Sosialisasi pengelolaan sampah di SD Negeri 1',
                'program_id' => null,
                'urutan' => 3,
            ],
            [
                'judul' => 'Workshop Kompos',
                'foto' => 'uploads/gallery/workshop-kompos.jpg',
                'deskripsi' => 'Pelatihan pembuatan kompos untuk ibu-ibu PKK',
                'program_id' => null,
                'urutan' => 4,
            ],
            [
                'judul' => 'Penghijauan Desa',
                'foto' => 'uploads/gallery/penghijauan.jpg',
                'deskripsi' => 'Penanaman pohon di area kritis desa',
                'program_id' => null,
                'urutan' => 5,
            ],
            [
                'judul' => 'Bank Sampah Launching',
                'foto' => 'uploads/gallery/bank-sampah.jpg',
                'deskripsi' => 'Peresmian bank sampah desa',
                'program_id' => null,
                'urutan' => 6,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}