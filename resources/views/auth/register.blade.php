<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Inventory Pangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f172a; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .register-card { background: #ffffff; border-radius: 16px; width: 100%; max-width: 450px; padding: 40px; }
    </style>
</head>
<body>
<div class="register-card shadow-lg">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Daftar Akun Baru</h3>
        <p class="text-muted small">Buat akun untuk mengelola inventory pangan</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap Anda" required value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Password (Minimal 6 Karakter)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-success w-100 fw-semibold py-2 mb-3">Daftar Sekarang</button>
        <div class="text-center">
            <a href="{{ route('login') }}" class="text-decoration-none small text-primary">Sudah punya akun? Login di sini</a>
        </div>
    </form>
</div>
</body>
</html>