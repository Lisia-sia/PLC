@extends('layouts.app')

@section('title', 'Edukasi - PLC')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Artikel Edukasi</h2>
            <p>Artikel dan tips untuk menjaga kelestarian lingkungan.</p>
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
                            @if($article->user)
                            • <i class="bi bi-person me-1"></i>{{ $article->user->name }}
                            @endif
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
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <p class="text-muted mt-3">Belum ada artikel edukasi. Kami sedang menyiapkan konten terbaik! 📚</p>
                <a href="{{ route('home') }}" class="btn btn-primary-custom">Kembali ke Beranda</a>
            </div>
            @endforelse
        </div>
        
        @if(isset($articles) && $articles->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
        @endif
    </div>
</section>
@endsection