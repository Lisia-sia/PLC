@extends('layouts.app')

@section('title', $program->nama_program ?? 'Detail Program')

@section('content')
<section class="section">
    <div class="container">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            @if($program->gambar)
            <img src="{{ asset($program->gambar) }}" class="card-img-top" style="height: 400px; object-fit: cover;" alt="{{ $program->nama_program }}">
            @endif
            
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="program-badge">{{ ucfirst($program->status) }}</span>
                    <small class="text-muted">
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ \Carbon\Carbon::parse($program->tanggal_mulai)->format('d F Y') }}
                        @if($program->tanggal_selesai)
                        - {{ \Carbon\Carbon::parse($program->tanggal_selesai)->format('d F Y') }}
                        @endif
                    </small>
                </div>
                
                <h1 class="fw-bold mb-3" style="color: var(--primary-green);">{{ $program->nama_program }}</h1>
                
                @if($program->lokasi)
                <p class="text-muted mb-3">
                    <i class="bi bi-geo-alt-fill me-2 text-success"></i>{{ $program->lokasi }}
                </p>
                @endif
                
                <div class="mb-4">
                    <p class="lead">{{ $program->deskripsi }}</p>
                </div>
                
                @if($program->tujuan)
                <div class="alert alert-info border-0" style="background-color: var(--light-green);">
                    <h5 class="fw-bold text-success mb-2"><i class="bi bi-bullseye me-2"></i>Tujuan Program</h5>
                    <p class="mb-0">{{ $program->tujuan }}</p>
                </div>
                @endif
                
                <div class="row mt-4">
                    <div class="col-md-4 mb-2">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <i class="bi bi-people-fill text-success fs-3"></i>
                            <p class="mb-0 mt-2 fw-bold">{{ $program->target_relawan }}</p>
                            <small class="text-muted">Target Relawan</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <i class="bi bi-person-check-fill text-success fs-3"></i>
                            <p class="mb-0 mt-2 fw-bold">{{ $program->terdaftar_relawan }}</p>
                            <small class="text-muted">Terdaftar</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="p-3 bg-light rounded-3 text-center">
                            <i class="bi bi-check-circle-fill text-success fs-3"></i>
                            <p class="mb-0 mt-2 fw-bold">{{ $program->status === 'aktif' ? 'Aktif' : 'Selesai' }}</p>
                            <small class="text-muted">Status</small>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex gap-3 mt-4">
                    @if($program->status === 'aktif')
                    <a href="{{ route('volunteers.create', ['program_id' => $program->id]) }}" class="btn btn-primary-custom">
                        <i class="bi bi-people-fill me-2"></i>Daftar Jadi Relawan
                    </a>
                    @endif
                    <a href="{{ route('donasi.create') }}" class="btn btn-outline-custom">
                        <i class="bi bi-heart-fill me-2"></i>Donasi untuk Program Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection