<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run()
    {
        $programs = [
            [
                'nama_program' => 'Penanaman Pohon',
                'slug' => 'penanaman-pohon',
                'deskripsi' => 'Program penanaman 1000 pohon di area kritis untuk memulihkan ekosistem hutan.',
                'tujuan' => 'Menghijaukan lahan kritis dan meningkatkan kualitas udara',
                'tanggal_mulai' => '2026-05-01',
                'tanggal_selesai' => '2026-05-03',
                'lokasi' => 'Desa Kedaleman, Banyuwangi',
                'target_relawan' => 100,
                'terdaftar_relawan' => 45,
                'status' => 'aktif',
                'gambar' => 'uploads/programs/penanaman-pohon.jpg',
            ],
            [
                'nama_program' => 'Bersih Sungai',
                'slug' => 'bersih-sungai',
                'deskripsi' => 'Gerakan membersihkan sungai dari sampah plastik dan limbah rumah tangga.',
                'tujuan' => 'Mengurangi pencemaran sungai dan meningkatkan kesadaran masyarakat',
                'tanggal_mulai' => '2026-04-20',
                'tanggal_selesai' => '2026-04-20',
                'lokasi' => 'Sungai Karang, Desa Kedaleman',
                'target_relawan' => 50,
                'terdaftar_relawan' => 23,
                'status' => 'aktif',
                'gambar' => 'uploads/programs/bersih-sungai.jpg',
            ],
            [
                'nama_program' => 'Edukasi Lingkungan',
                'slug' => 'edukasi-lingkungan',
                'deskripsi' => 'Workshop dan seminar untuk meningkatkan kesadaran masyarakat tentang pentingnya menjaga lingkungan.',
                'tujuan' => 'Edukasi masyarakat tentang pengelolaan sampah dan pelestarian lingkungan',
                'tanggal_mulai' => '2026-06-01',
                'tanggal_selesai' => null,
                'lokasi' => 'Balai Desa Kedaleman',
                'target_relawan' => 30,
                'terdaftar_relawan' => 18,
                'status' => 'aktif',
                'gambar' => 'uploads/programs/edukasi.jpg',
            ],
            [
                'nama_program' => 'Urban Farming',
                'slug' => 'urban-farming',
                'deskripsi' => 'Program pertanian kota untuk mendukung ketahanan pangan lokal.',
                'tujuan' => 'Meningkatkan ketahanan pangan dan mengurangi jejak karbon',
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => null,
                'lokasi' => 'Desa Kedaleman',
                'target_relawan' => 25,
                'terdaftar_relawan' => 0,
                'status' => 'segera',
                'gambar' => 'uploads/programs/urban-farming.jpg',
            ],
            [
                'nama_program' => 'Konservasi Gunung',
                'slug' => 'konservasi-gunung',
                'deskripsi' => 'Program pelestarian ekosistem pegunungan dan pendakian bertanggung jawab.',
                'tujuan' => 'Melestarikan ekosistem gunung dan mengurangi sampah pendakian',
                'tanggal_mulai' => '2026-08-01',
                'tanggal_selesai' => null,
                'lokasi' => 'Gunung Ijen, Banyuwangi',
                'target_relawan' => 40,
                'terdaftar_relawan' => 0,
                'status' => 'aktif',
                'gambar' => 'uploads/programs/konservasi-gunung.jpg',
            ],
            [
                'nama_program' => 'Bank Sampah',
                'slug' => 'bank-sampah',
                'deskripsi' => 'Pengelolaan sampah berbasis komunitas untuk mendaur ulang limbah rumah tangga.',
                'tujuan' => 'Mengurangi sampah dan meningkatkan nilai ekonomi sampah',
                'tanggal_mulai' => '2026-04-15',
                'tanggal_selesai' => null,
                'lokasi' => 'Balai Desa Kedaleman',
                'target_relawan' => 20,
                'terdaftar_relawan' => 0,
                'status' => 'segera',
                'gambar' => 'uploads/programs/bank-sampah.jpg',
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }
    }
}