@extends('layouts.app')

@section('title', 'Terima Kasih!')

@section('content')
<section class="section d-flex align-items-center" style="min-height:60vh;">
    <div class="container text-center">
        <div class="card border-0 shadow-lg p-5" style="border-radius:20px;">
            <div class="mb-4">
                <div style="width:100px;height:100px;background:var(--light-green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                    <i class="bi bi-check-lg fs-1" style="color:var(--primary-green);"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-3" style="color:var(--primary-green);">Terima Kasih!</h2>
            <p class="lead text-muted mb-4">Donasi kamu telah kami terima dan sedang diverifikasi.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary-custom">Kembali ke Beranda</a>
                <a href="{{ route('donasi.create') }}" class="btn btn-outline-custom">Donasi Lagi</a>
            </div>
        </div>
    </div>
</section>
@endsection