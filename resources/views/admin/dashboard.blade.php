@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<section class="py-5" style="padding-top: 120px; min-height: 100vh;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: var(--primary-green);">Dashboard Admin</h2>
                <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-custom">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Website
            </a>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Stat Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-cash-coin fs-2 text-success"></i>
                        <h3 class="mt-2 mb-0">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</h3>
                        <small class="text-muted">Total Donasi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-hourglass-split fs-2 text-warning"></i>
                        <h3 class="mt-2 mb-0">{{ $donasiPending }}</h3>
                        <small class="text-muted">Donasi Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-2 text-info"></i>
                        <h3 class="mt-2 mb-0">{{ $volunteerPending }}</h3>
                        <small class="text-muted">Relawan Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-building fs-2 text-primary"></i>
                        <h3 class="mt-2 mb-0">{{ $mitraPending }}</h3>
                        <small class="text-muted">Mitra Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-journal-text fs-2 text-secondary"></i>
                        <h3 class="mt-2 mb-0">{{ $totalArtikel }}</h3>
                        <small class="text-muted">Total Artikel</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check fs-2 text-danger"></i>
                        <h3 class="mt-2 mb-0">{{ $totalProgram }}</h3>
                        <small class="text-muted">Program Aktif</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-3 mb-5">
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.donasi.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-wallet2 fs-1 text-success"></i>
                        <h5 class="mt-2 mb-0">Kelola Donasi</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.volunteers.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-people fs-1 text-info"></i>
                        <h5 class="mt-2 mb-0">Kelola Relawan</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.mitra.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-handshake fs-1 text-primary"></i>
                        <h5 class="mt-2 mb-0">Kelola Mitra</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.articles.index') }}" class="card border-0 shadow-sm text-decoration-none h-100">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-journal-text fs-1 text-secondary"></i>
                        <h5 class="mt-2 mb-0">Kelola Artikel</h5>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="fw-bold">Donasi Terbaru</h5>
                    </div>
                    <div class="card-body">
                        @if($recentDonasis->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentDonasis as $d)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">{{ $d->nama_donatur }}</h6>
                                        <small class="text-muted">
                                            @if($d->tipe_donasi === 'uang')
                                            Rp {{ number_format($d->jumlah, 0, ',', '.') }}
                                            @else
                                            {{ $d->nama_barang }} ({{ $d->jumlah_barang }} {{ $d->satuan_barang }})
                                            @endif
                                        </small>
                                    </div>
                                    <span class="badge {{ $d->status === 'verified' ? 'bg-success' : ($d->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($d->status) }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted text-center">Belum ada donasi</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-0">
                        <h5 class="fw-bold">Relawan Terbaru</h5>
                    </div>
                    <div class="card-body">
                        @if($recentVolunteers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentVolunteers as $v)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">{{ $v->nama_lengkap }}</h6>
                                        <small class="text-muted">{{ $v->email }}</small>
                                    </div>
                                    <span class="badge {{ $v->status === 'approved' ? 'bg-success' : ($v->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($v->status) }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted text-center">Belum ada relawan</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection