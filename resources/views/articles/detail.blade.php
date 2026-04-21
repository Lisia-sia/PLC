@extends('layouts.app')

@section('title', $article->judul ?? 'Artikel')

@section('content')
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    @if($article->gambar)
                    <img src="{{ asset($article->gambar) }}" class="card-img-top" style="height: 400px; object-fit: cover;" alt="{{ $article->judul }}">
                    @endif
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="text-muted small mb-3">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d F Y') : 'Draft' }}
                            @if($article->user)
                            • <i class="bi bi-person me-1"></i>{{ $article->user->name }}
                            @endif
                        </div>
                        
                        <h1 class="fw-bold mb-4" style="color: var(--primary-green);">{{ $article->judul }}</h1>
                        
                        @if($article->excerpt)
                        <div class="alert alert-light border-start border-success border-3 mb-4">
                            <p class="fst-italic mb-0">{{ $article->excerpt }}</p>
                        </div>
                        @endif
                        
                        <div class="article-content">
                            {!! nl2br(e($article->konten)) !!}
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection