<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris TEFA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container" style="max-width: 420px;">
    <div class="text-center mb-4">
        <div class="d-inline-flex p-3 bg-primary text-white rounded-circle mb-2 shadow-sm fs-3">
            <i class="ri-shield-user-line"></i>
        </div>
        <h4 class="fw-bold text-dark mb-1">Inventaris TEFA</h4>
        <p class="text-muted small">Silakan masuk menggunakan akun admin Anda.</p>
    </div>

    <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 rounded-3 small mb-3 border-0 d-flex align-items-center gap-2">
                <i class="ri-error-warning-line fs-5"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-secondary fw-bold text-uppercase small" style="font-size: 11px; letter-spacing: 0.5px;">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-light text-secondary"><i class="ri-mail-line"></i></span>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="admin@tefa.com" class="form-control bg-light border-light px-3 py-2" style="font-size: 13.5px;">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-secondary fw-bold text-uppercase small" style="font-size: 11px; letter-spacing: 0.5px;">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-light text-secondary"><i class="ri-lock-line"></i></span>
                    <input type="password" name="password" id="password" required placeholder="••••••••" class="form-control bg-light border-light px-3 py-2" style="font-size: 13.5px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold small shadow-sm">
                Masuk ke Dashboard <i class="ri-arrow-right-line align-middle ms-1"></i>
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
