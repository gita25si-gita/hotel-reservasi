<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Hotel Archata</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/archata.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Jost', sans-serif;
            background-color: var(--krem, #f6f1e7);
            color: var(--hijau, #14322b);
        }

        h1, h2, h3, .brand-title {
            font-family: 'Cormorant Garamond', serif;
        }

        .admin-sidebar {
            background-color: var(--hijau, #14322b);
            color: var(--krem, #f6f1e7);
            min-height: 100vh;
        }

        .admin-sidebar a {
            color: rgba(246, 241, 231, 0.85);
            text-decoration: none;
        }

        .admin-sidebar a.active,
        .admin-sidebar a:hover {
            color: var(--emas, #c9a45c);
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid rgba(201, 164, 92, 0.35);
            border-radius: 8px;
        }

        .text-emas {
            color: var(--emas, #c9a45c);
        }

        .bg-hijau {
            background-color: var(--hijau, #14322b);
            color: var(--krem, #f6f1e7);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar Admin --}}
            <aside class="col-md-3 col-lg-2 admin-sidebar p-4">
                <div class="mb-4 pb-3 border-bottom border-secondary">
                    <h3 class="brand-title text-emas mb-0">ARCHATA</h3>
                    <small class="d-block">Panel Admin Hotel</small>
                </div>
                <nav class="nav flex-column gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="py-2 active">Dashboard</a>
                    <a href="{{ route('home') }}" class="py-2">Lihat Website Publik</a>
                </nav>
            </aside>

            {{-- Konten Utama Admin --}}
            <main class="col-md-9 col-lg-10 p-4 p-lg-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <small class="text-uppercase text-emas fw-semibold">Manajemen Hotel Archata</small>
                        <h1 class="h2 mb-0">Dashboard Admin</h1>
                    </div>
                    <span class="badge bg-hijau px-3 py-2">Tahap 1 — Struktur Dasar</span>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="stat-card p-4">
                            <small class="text-muted d-block mb-1">Tipe Kamar</small>
                            <h2 class="mb-0">{{ $ringkasan['jumlah_kamar'] }}</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-4">
                            <small class="text-muted d-block mb-1">Menunggu Verifikasi</small>
                            <h2 class="mb-0">{{ $ringkasan['menunggu_verifikasi'] }}</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-4">
                            <small class="text-muted d-block mb-1">Total Tamu</small>
                            <h2 class="mb-0">{{ $ringkasan['total_tamu'] }}</h2>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>