@extends('layouts.app')

@section('title', 'Galeri - PLC')

@section('content')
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
                <i class="bi bi-image fs-1 text-muted"></i>
                <p class="text-muted mt-3">Belum ada galeri kegiatan.</p>
            </div>
            @endforelse
        </div>
        
        @if(isset($galleries) && $galleries->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $galleries->links() }}
        </div>
        @endif
    </div>
</section>
@endsection