<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        $articles = [
            [
                'judul' => 'Tips Mengurangi Sampah Plastik di Rumah',
                'slug' => 'tips-mengurangi-sampah-plastik-di-rumah',
                'excerpt' => 'Langkah sederhana yang bisa kamu lakukan sehari-hari untuk mengurangi penggunaan plastik sekali pakai.',
                'konten' => 'Plastik sekali pakai menjadi salah satu penyumbang terbesar sampah di Indonesia. Berikut tips mudah yang bisa Anda terapkan:

1. **Bawa Tas Belanja Sendiri**
   Selalu sediakan tas kain atau tas belanja reusable di tas Anda.

2. **Gunakan Botol Minum Reusable**
   Ganti botol plastik dengan botol minum stainless atau kaca.

3. **Hindari Sedotan Plastik**
   Gunakan sedotan stainless, bambu, atau langsung minum dari gelas.

4. **Beli dalam Kemasan Besar**
   Lebih ekonomis dan mengurangi jumlah kemasan plastik.

5. **Kompos Sampah Organik**
   Olah sisa makanan menjadi kompos untuk tanaman.',
                'gambar' => 'uploads/articles/tips-plastik.jpg',
                'user_id' => 1,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'judul' => 'Dampak Pemanasan Global Terhadap Ekosistem Laut',
                'slug' => 'dampak-pemanasan-global-terhadap-ekosistem-laut',
                'excerpt' => 'Memahami bagaimana perubahan iklim mempengaruhi kehidupan di bawah laut dan apa yang bisa kita lakukan.',
                'konten' => 'Pemanasan global memberikan dampak serius terhadap ekosistem laut:

🌊 **Kenaikan Suhu Air Laut**
Suhu laut yang meningkat menyebabkan pemutihan karang (coral bleaching).

🌊 **Naiknya Permukaan Laut**
Mencairnya es di kutub menyebabkan naiknya permukaan laut.

🌊 **Pengasaman Laut**
Laut menyerap lebih banyak CO2, menyebabkan air menjadi lebih asam.

🌊 **Perubahan Arus Laut**
Mempengaruhi migrasi ikan dan ekosistem laut.',
                'gambar' => 'uploads/articles/pemanasan-laut.jpg',
                'user_id' => 1,
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'judul' => 'Manfaat Urban Farming untuk Lingkungan',
                'slug' => 'manfaat-urban-farming-untuk-lingkungan',
                'excerpt' => 'Pertanian kota bukan hanya soal pangan, tapi juga berkontribusi pada penurunan emisi karbon.',
                'konten' => 'Urban farming atau pertanian perkotaan memiliki banyak manfaat:

🌱 **Mengurangi Emisi Karbon**
Tanaman menyerap CO2 dan menghasilkan oksigen.

🌱 **Mengurangi Food Miles**
Makanan yang ditanam lokal mengurangi transportasi.

🌱 **Meningkatkan Kualitas Udara**
Tanaman membantu menyaring polutan udara.

🌱 **Mengelola Sampah Organik**
Sisa makanan bisa dijadikan kompos untuk tanaman.',
                'gambar' => 'uploads/articles/urban-farming.jpg',
                'user_id' => 1,
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}