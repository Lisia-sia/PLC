<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email - PLC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7f1; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(46, 89, 54, 0.1); width: 100%; max-width: 500px; text-align: center; }
        .icon-circle { width: 60px; height: 60px; background: #e8f5e9; color: #2E5936; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.5rem; }
        .btn-primary-custom { background: linear-gradient(135deg, #2E5936, #4A7C59); border: none; padding: 0.8rem; border-radius: 50px; color: #fff; font-weight: 600; width: 100%; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="icon-circle">
            <i class="bi bi-envelope-check-fill"></i>
        </div>
        
        <h4 class="fw-bold mb-2">Verifikasi Email Anda</h4>
        <p class="text-muted small mb-4">
            Terima kasih telah mendaftar! Sebelum memulai, bisakah Anda memverifikasi alamat email Anda dengan mengklik link yang baru saja kami kirim? Jika Anda tidak menerima email, silakan kirim ulang.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success small" role="alert">
                Link verifikasi baru telah dikirim ke email Anda.
            </div>
        @endif

        <div class="d-grid gap-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary-custom">Kirim Ulang Email Verifikasi</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-muted text-decoration-none small">Log Out</button>
            </form>
        </div>
    </div>
</body>
</html>