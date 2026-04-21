@extends('layouts.app')

@section('title', 'Daftar Relawan - PLC')

@section('content')
<section class="section" style="background: linear-gradient(135deg, var(--light-green), #fff);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div style="width: 80px; height: 80px; background: var(--accent-green); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <i class="bi bi-people-fill fs-3" style="color: var(--primary-green);"></i>
                            </div>
                            <h3 class="fw-bold" style="color: var(--primary-green);">Daftar Jadi Relawan</h3>
                            <p class="text-muted">Bergabung dalam aksi nyata menjaga lingkungan</p>
                        </div>

                        @if($errors->any())
                        <div class="alert alert-danger alert-custom">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form action="{{ route('volunteers.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. WhatsApp <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" name="no_hp" value="{{ old('no_hp') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin">
                                        <option value="">Pilih...</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Contoh: Mahasiswa, Karyawan, dll">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Keahlian Khusus</label>
                                    <input type="text" class="form-control" name="keahlian" value="{{ old('keahlian') }}" placeholder="Contoh: Fotografi, Medis, Logistik">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pilih Program (Opsional)</label>
                                    <select class="form-select" name="program_id">
                                        <option value="">-- Gabung Umum / Pilih Nanti --</option>
                                        @foreach($programs as $prog)
                                        <option value="{{ $prog->id }}" {{ ($program && $program->id == $prog->id) ? 'selected' : '' }}>
                                            {{ $prog->nama_program }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Motivasi / Alasan Bergabung <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="alasan" rows="3" required>{{ old('alasan') }}</textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                        <i class="bi bi-check-circle-fill me-2"></i>Daftar Sekarang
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