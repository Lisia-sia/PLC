@extends('layouts.app')

@section('title', 'Ajukan Mitra - PLC')

@section('content')
<section class="section" style="background: linear-gradient(135deg, var(--light-green), #fff);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div style="width:80px;height:80px;background:var(--light-green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                                <i class="bi bi-handshake fs-3" style="color:var(--primary-green);"></i>
                            </div>
                            <h3 class="fw-bold" style="color:var(--primary-green);">Pengajuan Kemitraan</h3>
                            <p class="text-muted">Mari berkolaborasi untuk lingkungan yang lebih baik</p>
                        </div>

                        @if($errors->any())
                        <div class="alert alert-danger alert-custom">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form action="{{ route('mitra.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Instansi *</label>
                                    <input type="text" class="form-control" name="nama_instansi" value="{{ old('nama_instansi') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Penanggung Jawab *</label>
                                    <input type="text" class="form-control" name="nama_penanggung_jawab" value="{{ old('nama_penanggung_jawab') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. WhatsApp *</label>
                                    <input type="tel" class="form-control" name="no_hp" value="{{ old('no_hp') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat *</label>
                                    <textarea class="form-control" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Bidang Kerjasama *</label>
                                    <select class="form-select" name="bidang_kerjasama" required>
                                        <option value="">Pilih...</option>
                                        <option value="Sponsorship">Sponsorship</option>
                                        <option value="Volunteer Program">Volunteer Program</option>
                                        <option value="Edukasi">Edukasi & Pelatihan</option>
                                        <option value="Alat">Penyediaan Alat</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Upload Proposal (PDF/DOC) *</label>
                                    <input type="file" class="form-control" name="proposal" accept=".pdf,.doc,.docx" required>
                                    <small class="text-muted">Maksimal 5MB</small>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                        <i class="bi bi-send-fill me-2"></i>Kirim Pengajuan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection