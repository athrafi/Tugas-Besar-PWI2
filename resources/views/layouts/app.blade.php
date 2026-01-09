<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voxify Pro Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif; /* Ganti font biar modern */
            overflow-x: hidden;
        }
        
        /* SIDEBAR MEWAH (Gradasi Senada Welcome Page) */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); /* Biru Gelap Elegan */
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 30px;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 0 25px 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar-brand {
            font-weight: 700;
            font-size: 24px;
            color: #3b82f6; /* Biru terang */
            letter-spacing: 1px;
            display: flex; 
            align-items: center; 
            gap: 10px;
        }

        .nav-link {
            color: #94a3b8; /* Abu muda */
            padding: 16px 30px;
            font-size: 15px;
            font-weight: 500;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.1); /* Biru transparan */
            color: #60a5fa;
            border-left: 4px solid #60a5fa;
        }

        .nav-link i { width: 25px; text-align: center; margin-right: 10px; }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        /* HEADER HALAMAN (Judul Besar) */
        .page-header {
            margin-bottom: 30px;
        }
        .page-title { font-weight: 700; color: #1e293b; font-size: 28px; }
        .page-subtitle { color: #64748b; font-size: 14px; }

        /* KARTU MEWAH (Glass Effect Dikit) */
        .card-custom {
            border: none;
            border-radius: 20px; /* Lebih tumpul */
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); /* Bayangan halus */
            background: #fff;
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        
        .card-custom:hover { transform: translateY(-5px); }

        .card-header-custom {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 25px;
        }

        /* TABEL MODERN */
        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            border: none;
            padding: 15px 25px;
        }
        .table td { padding: 15px 25px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        
        /* TOMBOL */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            padding: 10px 20px;
            border-radius: 10px;
        }
        .btn-primary:hover { box-shadow: 0 6px 15px rgba(37, 99, 235, 0.4); transform: translateY(-1px); }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="fa-solid fa-wave-square"></i> VOXIFY
            </div>
            <small class="text-muted d-block mt-2" style="font-size: 11px;">PRO VERSION 1.0</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                    <i class="fa-solid fa-layer-group"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('projects') ? 'active' : '' }}" href="{{ url('/projects') }}">
                    <i class="fa-solid fa-folder-closed"></i> My Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('tts') ? 'active' : '' }}" href="{{ url('/tts') }}">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> AI Generator
                </a>
            </li>
            <li class="nav-item mt-5">
                <a class="nav-link text-danger" href="{{ url('/') }}">
                    <i class="fa-solid fa-power-off"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('subtitle', 'Manage your audio projects efficiently.')</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-dark">Developer</div>
                    <small class="text-muted">Pro Plan</small>
                </div>
                <img src="https://ui-avatars.com/api/?name=Drivan&background=3b82f6&color=fff" class="rounded-circle shadow-sm" width="45">
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>