<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory Pangan</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: radial-gradient(circle at center, #f1f5f9 0%, #e2e8f0 100%); 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 420px;
            padding: 40px 32px;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 35px;
        }
        .brand-logo i {
            font-size: 2.2rem;
        }
        .brand-logo h3 {
            font-weight: 700;
            color: #111c2d;
            margin-bottom: 0;
            letter-spacing: -0.5px;
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #94a3b8;
        }
        .form-control {
            border-color: #cbd5e1;
            padding: 10px 12px;
            font-size: 0.9rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
        }
        .btn-login {
            background-color: #2563eb;
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background-color: #1d4ed8;
        }
        .footer-text {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 30px;
            text-center;
        }
        .secure-badge {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #b45309;
            background-color: #fef3c7;
            padding: 4px 8px;
            border-radius: 4px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <!-- CARD CONTAINER LOGIN -->
    <div class="login-card">
        
        <!-- Identitas Logo Box Seragam dengan Sidebar -->
        <div class="brand-logo">
            <i class="bi bi-box-fill text-primary"></i>
            <h3>Inventory Pangan</h3>
        </div>

        <!-- Notifikasi Eror / Validasi Gagal -->
        @if($errors->any())
            <div class="alert alert-danger border-0 small py-2 px-3 mb-3 text-center" style="border-radius: 8px;">
                <i class="bi bi-exclamation-circle-fill me-1"></i> Username atau password salah, silakan coba lagi
            </div>
        @endif

        <!-- FORM INPUT LOGIN -->
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username atau Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-secondary"></i></span>
                    <input type="text" name="email" class="form-control" placeholder="Masukkan username atau email" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-secondary"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login shadow-sm mb-3">Login</button>
            
            <!-- <div class="text-center">
                <a href="#" class="text-primary small text-decoration-none fw-medium" style="font-size: 0.8rem;">Lupa password?</a>
            </div> -->
        </form>
    </div>

    <!-- SUBTLE VISILY FOOTER SECURITY INFO -->
    <p class="footer-text text-center mb-1">© 2026 Inventory Pangan. Sistem Keamanan Terenkripsi.</p>
    <div class="d-flex gap-2 justify-content-center opacity-50" style="font-size: 0.65rem; font-weight: 700; color: #64748b;">
        <span>SSL SECURE</span>
        <span>•</span>
        <span>AES-256 BIT</span>
    </div>

    <!-- <div class="text-center mt-3 pt-3 border-top">
    <span class="small text-muted">Belum punya akun? </span>
    <a href="{{ route('register') }}" class="text-primary small text-decoration-none fw-bold">Daftar sekarang</a>
</div> -->

</body>
</html>