<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfirmasi Password - PLC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f7f1; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .auth-card { background: #fff; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(46, 89, 54, 0.1); width: 100%; max-width: 450px; border-top: 5px solid #4A7C59; }
        .form-control { padding: 0.8rem 1rem; border-radius: 0.5rem; }
        .btn-primary-custom { background: linear-gradient(135deg, #2E5936, #4A7C59); border: none; padding: 0.8rem; border-radius: 50px; color: #fff; font-weight: 600; width: 100%; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h4 class="fw-bold text-center mb-2">Konfirmasi Password</h4>
        <p class="text-muted text-center small mb-4">Ini adalah area aman aplikasi. Mohon konfirmasi password Anda sebelum melanjutkan.</p>

        @if ($errors->any())
            <div class="alert alert-danger small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label fw-medium">Password</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary-custom">Konfirmasi</button>
            </div>
        </form>
    </div>
</body>
</html>