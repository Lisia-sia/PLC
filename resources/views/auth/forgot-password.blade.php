<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - PLC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7f1; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(46, 89, 54, 0.1); width: 100%; max-width: 450px; border-top: 5px solid #4A7C59; }
        .auth-logo { text-align: center; margin-bottom: 1rem; color: #2E5936; font-weight: 700; font-size: 1.5rem; }
        .form-control { padding: 0.8rem 1rem; border-radius: 0.5rem; }
        .btn-primary-custom { background: linear-gradient(135deg, #2E5936, #4A7C59); border: none; padding: 0.8rem; border-radius: 50px; color: #fff; font-weight: 600; width: 100%; }
        .text-link { color: #2E5936; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-key-fill me-2"></i>Lupa Password?
        </div>
        <p class="text-center text-muted small mb-4">Masukkan email Anda untuk menerima link reset password.</p>

        @if ($errors->any())
            <div class="alert alert-danger small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success small mb-3" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label class="form-label fw-medium">Email</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="email@anda.com">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary-custom">Kirim Link Reset</button>
            </div>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-link small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
        </div>
    </div>
</body>
</html>