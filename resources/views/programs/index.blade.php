@extends('layouts.app')

@section('title', 'Program & Kegiatan - PLC')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Program & Kegiatan</h2>
            <p>Ikuti berbagai program kami untuk berkontribusi menjaga lingkungan.</p>
        </div>
        
        <div class="row g-4">
            @forelse($programs ?? [] as $program)
            <div class="col-lg-4 col-md-6">
                <div class="program-card">
                    <img src="{{ $program->gambar ? asset($program->gambar) : 'https://placehold.co/400x300/D4E6D9/2E5936?text=Program' }}" 
                         alt="{{ $program->nama_program }}" class="program-img">
                    <div class="program-body">
                        <span class="program-badge">{{ ucfirst($program->status) }}</span>
                        <h5 class="mt-2">{{ $program->nama_program }}</h5>
                        <p class="program-date">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ \Carbon\Carbon::parse($program->tanggal_mulai)->format('d M Y') }}
                            @if($program->tanggal_selesai)
                            - {{ \Carbon\Carbon::parse($program->tanggal_selesai)->format('d M Y') }}
                            @endif
                        </p>
                        <p class="text-muted small">{{ Str::limit($program->deskripsi, 100) }}</p>
                        
                        @if($program->lokasi)
                        <p class="program-date">
                            <i class="bi bi-geo-alt me-1"></i>{{ $program->lokasi }}
                        </p>
                        @endif
                        
                        <div class="mt-3">
                            @if($program->status === 'aktif')
                            <a href="{{ route('volunteers.create', ['program_id' => $program->id]) }}" 
                               class="btn btn-primary-custom w-100 mb-2">
                                <i class="bi bi-people-fill me-2"></i>Jadi Relawan
                            </a>
                            @endif
                            <a href="{{ route('program.detail', $program->slug) }}" 
                               class="btn btn-outline-custom btn-sm w-100">
                                Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada program yang tersedia. Cek lagi nanti ya! 🌱</p>
                <a href="{{ route('home') }}" class="btn btn-primary-custom">Kembali ke Beranda</a>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection