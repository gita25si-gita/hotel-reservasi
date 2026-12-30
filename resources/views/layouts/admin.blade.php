<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — Hotel Archata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --archata-green: #143628;
            --archata-green-dark: #0e261c;
            --archata-gold: #c6a15b;
            --archata-cream: #f8f6f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--archata-cream);
            color: #1f2937;
        }
        .font-serif {
            font-family: 'Cormorant Garamond', serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: var(--archata-green);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.78);
            padding: 0.75rem 1.25rem;
            margin: 0.2rem 0.75rem;
            border-radius: 0.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(198, 161, 91, 0.18);
            color: var(--archata-gold);
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.9rem 1.75rem;
        }
        .btn-archata {
            background-color: var(--archata-green);
            color: #fff;
            border: none;
        }
        .btn-archata:hover {
            background-color: var(--archata-green-dark);
            color: var(--archata-gold);
        }
        .card-archata {
            background: #fff;
            border: 1px solid rgba(20, 54, 40, 0.08);
            border-radius: 0.85rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        @media print {
            .sidebar, .topbar, .no-print, .alert { display: none !important; }
            .main-content { margin-left: 0 !important; }
            body { background: #fff !important; }
            .card-archata { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="brand">
                <div class="font-serif fs-3 fw-bold tracking-wide" style="color: var(--archata-gold); letter-spacing: 2px;">
                    ARCHATA
                </div>
                <small class="text-white-50">Hotel Management System</small>
            </div>

            <nav class="nav flex-column mt-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Ringkasan
                </a>
                <a href="{{ route('admin.rooms.index') }}"
                   class="nav-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
                    <i class="bi bi-door-open"></i> Kamar
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                   class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i> Reservasi
                </a>
                <a href="{{ route('admin.addons.index') }}"
                   class="nav-link {{ request()->routeIs('admin.addons.*') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> Fasilitas Tambahan
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                   class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <i class="bi bi-star"></i> Ulasan
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pengguna
                </a>

                <hr class="border-secondary opacity-25 mx-3 my-2">

                <a href="{{ url('/') }}" target="_blank" class="nav-link">
                    <i class="bi bi-globe2"></i> Lihat Website Hotel
                </a>
            </nav>
        </div>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="small text-white-50 mb-2 px-2">
                <i class="bi bi-person-circle me-1 text-warning"></i>
                {{ auth()->user()->name ?? 'Administrator' }}
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="main-content">
        <header class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h5 fw-bold mb-0" style="color: var(--archata-green);">
                    @yield('page-title', $__env->hasSection('page_title') ? $__env->yieldContent('page_title') : 'Dashboard Admin')
                </h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--archata-cream); color: var(--archata-green); border: 1px solid var(--archata-gold);">
                    <i class="bi bi-shield-check me-1"></i> Admin Archata
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>