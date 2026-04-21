@extends('layouts.app')

@section('title', 'Beranda - Peduli Lingkungan Community')

@section('content')

<!-- Hero Section -->
<section class="hero d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <img src="https://placehold.co/120x120/2E5936/FFFFFF?text=PLC" alt="Logo PLC" class="hero-logo">
                <h1>Bersama Menjaga Bumi Kita</h1>
                <p>Bergabunglah bersama ribuan relawan dalam misi pelestarian lingkungan untuk generasi mendatang.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('donasi.create') }}" class="btn btn-primary-custom">
                        <i class="bi bi-heart-fill me-2"></i>Mulai Aksimu Sekarang
                    </a>
                    <a href="{{ route('programs') }}" class="btn btn-secondary-custom">
                        <i class="bi bi-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number">Rp {{ number_format($totalDonasi ?? 0, 0, ',', '.') }}</div>
                    <div class="stat-label">Total Donasi Terverifikasi</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number">{{ $totalRelawan ?? 0 }}+</div>
                    <div class="stat-label">Relawan Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number">{{ $programs->count() ?? 0 }}</div>
                    <div class="stat-label">Program Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Kegiatan Terlaksana</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Misi Strategis -->
<section class="py-5">
    <div class="container py-4">
        <div class="section-title">
            <h2>Misi Strategis Kami</h2>
            <p>Kami bergerak dengan tujuan yang jelas untuk pemulihan lingkungan.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="vm-card">
                    <h4><i class="bi bi-tree me-2"></i>Restorasi Ekosistem</h4>
                    <p class="text-muted mb-0">Kami fokus pada pemulihan lahan kritis melalui penanaman pohon endemik dan pembersihan sungai secara berkala di wilayah terdampak.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vm-card" style="background-color: var(--primary-green); color: #fff;">
                    <h4 style="color: #fff;"><i class="bi bi-recycle me-2"></i>Zero Waste Advocacy</h4>
                    <p class="mb-0" style="opacity: 0.9;">Menedukasi masyarakat tentang pengelolaan sampah dari sumbernya untuk mengurangi residu ke TPA.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vm-card">
                    <h4><i class="bi bi-book me-2"></i>Kurikulum Hijau</h4>
                    <p class="text-muted mb-0">Program edukasi sekolah untuk mencetak generasi pemimpin yang ramah lingkungan.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vm-card">
                    <h4><i class="bi bi-lightbulb me-2"></i>Inovasi Teknologi Bersih</h4>
                    <p class="text-muted mb-0">Mendukung startup lokal dalam menciptakan solusi pengelolaan limbah berbasis teknologi modern.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="section" style="background-color: #fff;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold text-success mb-1">Aksi Nyata di Lapangan</h2>
                <p class="text-muted mb-0">Intip kegiatan terbaru komunitas kami.</p>
            </div>
            <a href="{{ route('programs') }}" class="btn btn-outline-success rounded-pill">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        
        <div class="row g-4">
            @forelse($programs ?? [] as $program)
            <div class="col-lg-3 col-md-6">
                <div class="program-card">
                    <img src="{{ $program->gambar ? asset($program->gambar) : 'https://placehold.co/400x200/D4E6D9/2E5936?text=Program' }}"
                         alt="{{ $program->nama_program }}" class="program-img">
                    <div class="program-body">
                        <span class="program-badge">{{ ucfirst($program->status) }}</span>
                        <h5 class="mt-2">{{ $program->nama_program }}</h5>
                        <p class="program-date">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ \Carbon\Carbon::parse($program->tanggal_mulai)->format('d M Y') }}
                        </p>
                        <p class="text-muted small">{{ Str::limit($program->deskripsi, 80) }}</p>
                        <a href="{{ route('program.detail', $program->slug) }}" class="btn btn-outline-custom btn-sm">
                            Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada program yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Articles Section -->
<section class="section" style="background: var(--light-green);">
    <div class="container">
        <div class="section-title">
            <h2>Pusat Edukasi Hijau</h2>
            <p>Pengetahuan adalah kunci perubahan. Akses materi gratis kami untuk mulai gaya hidup ramah lingkungan hari ini.</p>
        </div>
        <div class="row g-4">
            @forelse($articles ?? [] as $article)
            <div class="col-lg-4 col-md-6">
                <div class="article-card">
                    <img src="{{ $article->gambar ? asset($article->gambar) : 'https://placehold.co/400x200/D4E6D9/2E5936?text=Edukasi' }}"
                         alt="{{ $article->judul }}" class="article-img">
                    <div class="article-body">
                        <div class="article-meta">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d M Y') : 'Draft' }}
                        </div>
                        <h5>{{ $article->judul }}</h5>
                        <p class="text-muted small">{{ Str::limit($article->excerpt ?? $article->konten, 100) }}</p>
                        <a href="{{ route('article.detail', $article->slug) }}" class="btn btn-outline-custom btn-sm">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada artikel edukasi.</p>
            </div>
            @endforelse
        </div>
        @if(count($articles) > 0)
        <div class="text-center mt-4">
            <a href="{{ route('articles') }}" class="btn btn-outline-custom">
                Lihat Semua Artikel <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Gallery Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Galeri Kegiatan</h2>
            <p>Dokumentasi aksi nyata kami bersama masyarakat.</p>
        </div>
        <div class="gallery-grid">
            @forelse($galleries ?? [] as $gallery)
            <div class="gallery-item">
                <img src="{{ asset($gallery->foto) }}" alt="{{ $gallery->judul }}" loading="lazy">
                <div class="gallery-overlay">
                    <h6 class="mb-0">{{ $gallery->judul }}</h6>
                    @if($gallery->deskripsi)
                    <small class="d-block">{{ Str::limit($gallery->deskripsi, 50) }}</small>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada galeri kegiatan.</p>
            </div>
            @endforelse
        </div>
        @if(count($galleries) > 0)
        <div class="text-center mt-4">
            <a href="{{ route('gallery') }}" class="btn btn-outline-custom">
                Lihat Semua Galeri <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section">
    <div class="container">
        <h2>🌱 Mari Berkontribusi!</h2>
        <p>Setiap bantuan Anda, sekecil apapun, berarti besar bagi kelestarian lingkungan kita.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('donasi.create') }}" class="btn btn-light btn-lg">
                <i class="bi bi-heart-fill me-2"></i>Donasi Sekarang
            </a>
            <a href="{{ route('volunteers.create') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-people-fill me-2"></i>Jadi Relawan
            </a>
            <a href="{{ route('mitra.create') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-handshake me-2"></i>Ajukan Kemitraan
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    document.querySelectorAll('.program-card, .article-card, .stat-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
});
</script>
@endpush