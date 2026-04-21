@extends('layouts.app')

@section('title', 'Donasi - Peduli Lingkungan Community')

@section('content')
<section class="donasi-section py-5" style="background: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 100%); min-height: 100vh;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-heart-pulse-fill text-success" style="font-size: 2rem;"></i>
            </div>
            <h2 class="fw-bold text-success mb-2">💚 Donasi Sekarang</h2>
            <p class="text-muted mb-0">Setiap kontribusi Anda berarti bagi kelestarian lingkungan</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4" role="alert" style="background: #d4edda; border-left: 4px solid #28a745;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white py-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-wallet2 fs-4 me-3"></i>
                    <div>
                        <h5 class="mb-0 fw-bold">Pilih Tipe Donasi</h5>
                        <small class="opacity-75">Pilih sesuai bentuk dukungan yang ingin Anda berikan</small>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-center mb-4">
                    <div class="btn-group btn-group-lg w-100" role="group" aria-label="Tipe Donasi">
                        <input type="radio" class="btn-check" name="tipe_donasi" id="tipeUang" value="uang" checked onchange="toggleDonasiForm()">
                        <label class="btn btn-outline-success active-toggle" for="tipeUang" style="border-radius: 12px 0 0 12px; padding: 12px 20px; font-weight: 500;">
                            <i class="bi bi-cash-coin me-2"></i>Donasi Uang
                        </label>
                        <input type="radio" class="btn-check" name="tipe_donasi" id="tipeBarang" value="barang" onchange="toggleDonasiForm()">
                        <label class="btn btn-outline-success active-toggle" for="tipeBarang" style="border-radius: 0 12px 12px 0; padding: 12px 20px; font-weight: 500;">
                            <i class="bi bi-box-seam me-2"></i>Donasi Barang
                        </label>
                    </div>
                </div>

                <!-- FORM DONASI UANG -->
                <div id="formUang" class="donasi-form">
                    <div class="card bg-light border-0 rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-success mb-3">
                                <i class="bi bi-info-circle me-2"></i>Informasi Pembayaran
                            </h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-3 border">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="fw-bold">Bank BCA</span>
                                        </div>
                                        <p class="mb-1 text-muted small">No. Rekening</p>
                                        <div class="d-flex align-items-center">
                                            <code class="bg-light px-3 py-2 rounded me-2 fw-bold">123-456-7890</code>
                                            <button class="btn btn-sm btn-outline-success" onclick="copyToClipboard('1234567890')">
                                                <i class="bi bi-clipboard"></i>
                                            </button>
                                        </div>
                                        <p class="mb-0 mt-2 text-muted small">a.n <strong>Peduli Lingkungan Community</strong></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-3 border text-center">
                                        <span class="badge bg-success mb-2">📱 QRIS</span>
                                        <div class="bg-white border rounded-3 p-3 d-inline-block mb-2" style="width: 150px; height: 150px;">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=PLC-DONASI-DEMO" alt="QRIS PLC" class="img-fluid" style="max-height: 120px;">
                                        </div>
                                        <p class="mb-0 text-muted small">Scan untuk bayar instan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-info mt-3 mb-0 rounded-3" style="font-size: 0.9rem;">
                                <i class="bi bi-lightbulb me-1"></i>
                                <strong>Tip:</strong> Setelah transfer, upload bukti di form bawah. Verifikasi maksimal 1x24 jam.
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data" id="donasiForm">
                        @csrf
                        <input type="hidden" name="tipe_donasi" value="uang" id="inputTipeDonasi">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control form-control-lg" name="nama_donatur" value="{{ old('nama_donatur') }}" required placeholder="Nama Anda">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control form-control-lg" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">No. WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-whatsapp"></i></span>
                                    <input type="tel" class="form-control form-control-lg" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812-3456-7890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nominal Donasi (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" class="form-control form-control-lg" name="jumlah" value="{{ old('jumlah') }}" required min="1000" placeholder="10000" id="inputNominal">
                                </div>
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="setNominal(25000)">25rb</button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="setNominal(50000)">50rb</button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="setNominal(100000)">100rb</button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="setNominal(250000)">250rb</button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Metode Pembayaran</label>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="metode_pembayaran" id="metodeTransfer" value="transfer" checked>
                                        <label class="btn btn-outline-success w-100 py-2" for="metodeTransfer">
                                            <i class="bi bi-bank me-1"></i>Transfer
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="metode_pembayaran" id="metodeQRIS" value="qris">
                                        <label class="btn btn-outline-success w-100 py-2" for="metodeQRIS">
                                            <i class="bi bi-qr-code me-1"></i>QRIS
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="metode_pembayaran" id="metodeTunai" value="tunai">
                                        <label class="btn btn-outline-success w-100 py-2" for="metodeTunai">
                                            <i class="bi bi-cash me-1"></i>Tunai
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Upload Bukti Transfer <span class="text-danger">*</span></label>
                                <div class="upload-area border-2 border-dashed rounded-4 p-4 text-center cursor-pointer" id="dropZone" style="background: #f8f9fa; transition: all 0.3s;">
                                    <input type="file" class="d-none" name="bukti_transfer" id="fileInput" accept="image/*,.pdf" required onchange="previewFile(this)">
                                    <label for="fileInput" class="cursor-pointer w-100 h-100 d-block">
                                        <i class="bi bi-cloud-upload fs-1 text-success mb-2"></i>
                                        <p class="mb-1 fw-medium">Klik atau drag file ke sini</p>
                                        <small class="text-muted">JPG, PNG, PDF • Maksimal 2MB</small>
                                    </label>
                                </div>
                                <div id="filePreview" class="mt-3 d-none">
                                    <div class="card border-success">
                                        <div class="card-body py-2">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-file-earmark-check text-success fs-4 me-3"></i>
                                                <div class="flex-grow-1">
                                                    <p class="mb-0 fw-medium" id="fileName">filename.jpg</p>
                                                    <small class="text-muted" id="fileSize">1.2 MB</small>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile()">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                            <img id="previewImg" class="mt-2 rounded" style="max-height: 150px; display: none;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Pesan / Doa <small class="text-muted">(Opsional)</small></label>
                                <textarea class="form-control" name="pesan" rows="3" placeholder="Tulis pesan atau doa Anda untuk lingkungan...">{{ old('pesan') }}</textarea>
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg py-3 rounded-4 fw-bold shadow-sm" style="background: linear-gradient(135deg, #2E5936, #4A7C59); border: none;">
                                <i class="bi bi-send-check me-2"></i>Kirim Donasi Sekarang
                            </button>
                        </div>
                        <p class="text-center text-muted small mt-3">
                            <i class="bi bi-shield-check me-1"></i>
                            Data Anda aman & hanya digunakan untuk verifikasi donasi
                        </p>
                    </form>
                </div>

                <!-- FORM DONASI BARANG -->
                <div id="formBarang" class="donasi-form" style="display: none;">
                    <div class="card bg-warning bg-opacity-10 border-warning border-0 rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-warning-emphasis mb-3">
                                <i class="bi bi-truck me-2"></i>Donasi Barang
                            </h6>
                            <p class="mb-3">Kami menerima donasi barang untuk mendukung kegiatan lingkungan:</p>
                            <div class="row g-2">
                                <div class="col-6 col-md-3">
                                    <div class="p-2 bg-white rounded text-center small">
                                        <i class="bi bi-cup-hot text-success"></i><br>Minuman
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 bg-white rounded text-center small">
                                        <i class="bi bi-basket text-success"></i><br>Sembako
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 bg-white rounded text-center small">
                                        <i class="bi bi-broom text-success"></i><br>Alat Kebersihan
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 bg-white rounded text-center small">
                                        <i class="bi bi-tree text-success"></i><br>Bibit Tanaman
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-2">* Admin akan menghubungi untuk konfirmasi jadwal penjemputan</small>
                        </div>
                    </div>
                    <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="tipe_donasi" value="barang">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Nama Donatur <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control form-control-lg" name="nama_donatur" required placeholder="Nama Anda">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">No. WhatsApp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-whatsapp"></i></span>
                                    <input type="tel" class="form-control form-control-lg" name="no_hp" required placeholder="0812-3456-7890">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" name="nama_barang" placeholder="Contoh: Aqua botol 330ml" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-lg" name="jumlah_barang" min="1" placeholder="10" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium">Satuan <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" name="satuan_barang" required>
                                    <option value="">Pilih...</option>
                                    <option value="pcs">Pcs / Buah</option>
                                    <option value="botol">Botol</option>
                                    <option value="dus">Dus / Karton</option>
                                    <option value="karung">Karung</option>
                                    <option value="pack">Pack</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Deskripsi Barang <small class="text-muted">(Opsional)</small></label>
                                <textarea class="form-control" name="deskripsi_barang" rows="2" placeholder="Merk, kondisi, ukuran, dll."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Foto Barang <small class="text-muted">(Opsional)</small></label>
                                <input type="file" class="form-control form-control-lg" name="bukti_transfer" accept="image/*" onchange="previewFile(this)">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium">Alamat Penjemputan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="2" required placeholder="Alamat lengkap untuk penjemputan barang">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-warning btn-lg py-3 rounded-4 fw-bold shadow-sm text-dark" style="background: linear-gradient(135deg, #ffc107, #e0a800); border: none;">
                                <i class="bi bi-box-seam me-2"></i>Ajukan Donasi Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-shield-check text-success me-2 fs-5"></i>
                    <span>Transaksi Aman</span>
                </div>
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-receipt text-success me-2 fs-5"></i>
                    <span>Laporan Transparan</span>
                </div>
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-emoji-heart-eyes text-success me-2 fs-5"></i>
                    <span>Dampak Nyata</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.btn-check:checked + .btn-outline-success {
    background: #2E5936 !important;
    color: white !important;
    border-color: #2E5936 !important;
    box-shadow: 0 4px 12px rgba(46, 89, 54, 0.3);
}
.upload-area:hover {
    background: #e8f5e9 !important;
    border-color: #2E5936 !important;
}
.upload-area.dragover {
    background: #c8e6c9 !important;
    border-color: #2E5936 !important;
}
.form-control:focus, .form-select:focus {
    border-color: #4A7C59;
    box-shadow: 0 0 0 3px rgba(74, 124, 89, 0.15);
}
.donasi-form {
    animation: fadeIn 0.4s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function toggleDonasiForm() {
    const tipe = document.querySelector('input[name="tipe_donasi"]:checked').value;
    const formUang = document.getElementById('formUang');
    const formBarang = document.getElementById('formBarang');
    const inputTipe = document.getElementById('inputTipeDonasi');
    formUang.style.opacity = '0';
    formBarang.style.opacity = '0';
    setTimeout(() => {
        if (tipe === 'uang') {
            formUang.style.display = 'block';
            formBarang.style.display = 'none';
            inputTipe.value = 'uang';
        } else {
            formUang.style.display = 'none';
            formBarang.style.display = 'block';
            inputTipe.value = 'barang';
        }
        (tipe === 'uang' ? formUang : formBarang).style.opacity = '1';
    }, 200);
}

function setNominal(amount) {
    document.getElementById('inputNominal').value = amount;
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Nomor rekening disalin!');
    });
}

function previewFile(input) {
    const preview = document.getElementById('filePreview');
    const previewImg = document.getElementById('previewImg');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        preview.classList.remove('d-none');
        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                previewImg.classList.add('img-fluid', 'rounded');
            }
            reader.readAsDataURL(file);
        } else {
            previewImg.style.display = 'none';
        }
    }
}

function removeFile() {
    const input = document.getElementById('fileInput');
    const preview = document.getElementById('filePreview');
    const previewImg = document.getElementById('previewImg');
    input.value = '';
    preview.classList.add('d-none');
    previewImg.style.display = 'none';
}
</script>
@endsection