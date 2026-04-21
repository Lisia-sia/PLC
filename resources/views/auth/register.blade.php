<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - PLC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7f1; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(46, 89, 54, 0.1); width: 100%; max-width: 450px; border-top: 5px solid #4A7C59; }
        .auth-logo { text-align: center; margin-bottom: 1.5rem; color: #2E5936; font-weight: 700; font-size: 1.8rem; }
        .form-control { padding: 0.8rem 1rem; border-radius: 0.5rem; }
        .form-control:focus { border-color: #4A7C59; box-shadow: 0 0 0 0.2rem rgba(74, 124, 89, 0.25); }
        .btn-primary-custom { background: linear-gradient(135deg, #2E5936, #4A7C59); border: none; padding: 0.8rem; border-radius: 50px; color: #fff; font-weight: 600; width: 100%; }
        .btn-primary-custom:hover { opacity: 0.9; color: #fff; }
        .text-link { color: #2E5936; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-tree-fill me-2"></i>Daftar Akun
        </div>

        @if ($errors->any())
            <div class="alert alert-danger small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Lengkap</label>
                <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Anda">
            </div>

            <!-- Email Address -->
            <div class="mb-3">
                <label class="form-label fw-medium">Email</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="email@contoh.com">
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label fw-medium">Password</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label fw-medium">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary-custom">Daftar Sekarang</button>
            </div>
        </form>

        <div class="text-center mt-4">
            <p class="small text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-link">Login disini</a></p>
        </div>
    </div>
</body>
</html>