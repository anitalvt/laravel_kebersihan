<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kebersihan SMKN 1 MAJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --navy: #001f3f; --gold: #ffcc00; }
        body { background-color: #f4f7f6; overflow-x: hidden; margin: 0; }
        
        /* SIDEBAR FIXED */
        .sidebar { 
            width: 260px; height: 100vh; position: fixed; 
            background: var(--navy); display: flex; flex-direction: column; 
            z-index: 1000;
        }
        .sidebar-header { padding: 25px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-content { flex-grow: 1; overflow-y: auto; }
        
        .nav-link { 
            color: #bdc3c7; padding: 12px 25px; display: flex; align-items: center; 
            border-left: 4px solid transparent; transition: 0.3s; text-decoration: none;
        }
        .nav-link:hover, .nav-link.active { 
            background: rgba(255,255,255,0.05); color: white; border-left-color: var(--gold); 
        }
        .nav-link i { margin-right: 12px; font-size: 1.1rem; }

        /* TOP BAR */
        .top-bar {
            margin-left: 260px;
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        /* CONTENT AREA */
        .main-content { 
            margin-left: 260px; 
            min-height: calc(100vh - 70px); 
            padding: 30px; 
            display: flex; 
            flex-direction: column; 
        }
        
        .text-navy { color: #001f3f; }
        .sidebar-footer { padding: 15px; border-top: 1px solid rgba(255,255,255,0.1); }

        @media (max-width: 768px) {
            .sidebar { width: 0; display: none; }
            .main-content, .top-bar { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="sidebar-header text-center">
        <h4 class="fw-bold text-white m-0">Kebersihan</h4>
        <small class="text-warning small">SMKN 1 MAJA</small>
    </div>
    
    <div class="sidebar-content mt-3">
        <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
        </a>
        <a href="/input-nilai" class="nav-link {{ request()->is('input-nilai') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check-fill"></i> <span>Input Nilai</span>
        </a>
                <a href="/kelas" class="nav-link {{ request()->is('kelas*') ? 'active' : '' }}">
            <i class="bi bi-door-open-fill"></i> <span>Data Kelas</span>
        </a>
        
        {{-- MENU KHUSUS ADMIN --}}
        @role('admin')

        <a href="/kriteria" class="nav-link {{ request()->is('kriteria*') ? 'active' : '' }}">
            <i class="bi bi-list-check"></i> <span>Kriteria</span>
        </a>
        @endrole
    </div>

    <div class="sidebar-footer">
        <a href="/logout" class="nav-link text-danger fw-bold p-2">
            <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
        </a>
    </div>
</div>

{{-- TOP BAR --}}
<div class="top-bar">
    <div class="fw-bold text-secondary small">E-MONITORING KEBERSIHAN</div>
    <div class="d-flex align-items-center">
        <div class="text-end me-3">
            <span class="d-block fw-bold text-navy small">
            </span>
            <span class="badge bg-light text-dark border small" style="font-size: 10px;">
                {{ strtoupper(auth()->user()->getRoleNames()->first()) }}
            </span>
        </div>
        <i class="bi bi-person-circle fs-3 text-navy"></i>
    </div>
</div>

<div class="main-content">
    <div class="flex-grow-1">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="mt-5 pt-4 pb-3 border-top bg-white shadow-sm" style="margin: 30px -30px -30px -30px;">
        <div class="container-fluid px-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <h6 class="fw-bold text-navy mb-1 small">SMK Negeri 1 Maja</h6>
                    <p class="text-muted mb-0" style="font-size: 11px;">
                        <i class="bi bi-geo-alt-fill me-1 text-danger"></i> Jl. Pasukan Sindangkasih No.1, Maja, Majalengka
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-secondary" style="font-size: 11px;">&copy; 2026 <strong>Project Anita</strong></small>
                </div>
            </div>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>