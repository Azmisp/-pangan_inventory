<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Inventory Pangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        
        /* Sidebar Layout sesuai Gambar */
        .sidebar { 
            background-color: #111c2d; 
            width: 260px; 
            position: fixed; 
            top: 0; 
            left: 0; 
            bottom: 0; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
            padding: 24px 16px;
            z-index: 100;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 10px; color: #ffffff; text-decoration: none; font-weight: 700; font-size: 1.2rem; margin-bottom: 30px; padding-left: 8px; }
        .sidebar-brand i { font-size: 1.5rem; color: #ffffff; }
        .nav-section-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #475569; font-weight: 700; margin-top: 20px; margin-bottom: 8px; padding-left: 12px; }
        .sidebar .nav-link { color: #94a3b8; padding: 10px 12px; font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 12px; border-radius: 8px; transition: all 0.2s; }
        .sidebar .nav-link:hover { color: #ffffff; background-color: #1e293b; }
        .sidebar .nav-link.active { color: #ffffff; background-color: #1e293b; font-weight: 600; }
        .sidebar-logout-btn { background: none; border: none; color: #f87171; display: flex; align-items: center; gap: 12px; padding: 10px 12px; font-size: 0.9rem; width: 100%; text-align: left; border-radius: 8px; font-weight: 500; }
        .sidebar-logout-btn:hover { background-color: #7f1d1d33; color: #ef4444; }

        /* Top Navbar Layout */
        .navbar-custom { 
            background-color: #ffffff; 
            height: 70px; 
            margin-left: 260px; 
            padding: 0 40px; 
            border-bottom: 1px solid #e2e8f0; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            position: fixed; top: 0; right: 0; left: 0; z-index: 90;
        }
        .search-box { max-width: 300px; position: relative; }
        .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .search-box input { padding-left: 35px; background-color: #f8fafc; border-color: #e2e8f0; border-radius: 8px; font-size: 0.875rem; }
        .user-profile { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; background-color: #e2e8f0; }

        /* Main Content Layout */
        .main-content { margin-left: 260px; padding: 110px 40px 40px 40px; min-height: 100vh; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05), 0 1px 2px 0 rgba(0,0,0,0.03); background: #ffffff; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <a href="#" class="sidebar-brand">
                <i class="bi bi-box-fill text-primary"></i>
                <span>Inventory Pangan</span>
            </a>
            
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <div class="nav-section-title">Master Data</div>
                <li class="nav-item">
               <li class="nav-item">
    <a class="nav-link {{ Request::is('kategori-pangan*') ? 'active' : '' }}" href="{{ route('kategori-pangan.index') }}">
        <i class="bi bi-grid-fill"></i> Kategori Pangan
    </a>  <a class="nav-link {{ Request::is('pangan*') ? 'active' : '' }}" href="{{ route('pangan.index') }}">
                        <i class="bi bi-database-fill"></i> Daftar Pangan
                    </a>
                </li>
</li>
                <li class="nav-item">
    <a class="nav-link {{ Request::is('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
        <i class="bi bi-people-fill"></i> Manajemen Pengguna
    </a>
</li>


                <div class="nav-section-title">Operasional</div>
<li class="nav-item">
    <a class="nav-link {{ Request::is('persediaan*') ? 'active' : '' }}" href="{{ route('persediaan.index') }}">
        <i class="bi bi-box-seam-fill"></i> Persediaan
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ Request::is('laporan*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
        <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
    </a>
</li>
            </ul>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>

    <nav class="navbar navbar-custom">
        <h5 class="fw-bold text-dark mb-0">@yield('page_title', 'Dashboard Utama')</h5>

           <div class="dropdown">
    <div class="user-profile border-start ps-4" style="cursor: pointer;" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="text-end d-none d-sm-block">
            <p class="fw-bold mb-0 text-dark small">{{ Auth::user()->name }}</p>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;"><i class="bi bi-chevron-down"></i></p>
        </div>
        <div class="user-avatar d-flex align-items-center justify-content-center text-white fw-bold bg-primary small">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
    </div>
    
    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-3" style="width: 220px;">
        <li class="mb-2">
            <div class="fw-bold text-dark">{{ Auth::user()->name }}</div>
            <div class="text-muted small text-truncate">{{ Auth::user()->email }}</div>
        <li><hr class="dropdown-divider"></li>
                @csrf
                <button type="submit" class="dropdown-item text-danger p-0">
            </form>
        </li>
    </ul>
</div>
            </div>
        </div>
    </nav>

    <div class="main-content">
        @yield('content')
        <footer class="text-center text-muted small mt-5 pt-4 border-top">
            © 2026 Inventory Pangan — Sistem Manajemen Inventaris Terintegrasi.
        </footer>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>