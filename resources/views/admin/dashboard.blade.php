@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Pengelola')
@section('page_subtitle', 'Ringkasan okupansi, reservasi, dan pendapatan Hotel Archata')

@section('content')
{{-- 1. Kartu Ringkasan (4 Statistik Utama) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-archata p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total Tipe Kamar</div>
                    <div class="fs-2 fw-bold mt-1" style="color: var(--archata-green);">{{ $ringkasan['total_kamar'] }}</div>
                    <small class="text-muted">Kamar terdaftar di sistem</small>
                </div>
                <span class="badge rounded-3 p-2" style="background-color: var(--archata-green); color: var(--archata-gold);">
                    <i class="bi bi-door-open fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-archata p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Total Tamu Terdaftar</div>
                    <div class="fs-2 fw-bold mt-1" style="color: var(--archata-green);">{{ $ringkasan['total_tamu'] }}</div>
                    <small class="text-muted">Akun role tamu aktif</small>
                </div>
                <span class="badge rounded-3 p-2" style="background-color: var(--archata-green); color: var(--archata-gold);">
                    <i class="bi bi-people fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-archata p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Menunggu Verifikasi</div>
                    <div class="fs-2 fw-bold mt-1 text-warning">{{ $ringkasan['menunggu_verifikasi'] }}</div>
                    <small class="text-muted">Bukti bayar perlu dicek</small>
                </div>
                <span class="badge rounded-3 p-2 bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-archata p-3 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Pendapatan Bulan Ini</div>
                    <div class="fs-4 fw-bold mt-1" style="color: var(--archata-green);">
                        Rp {{ number_format($ringkasan['pendapatan_bulan_ini'], 0, ',', '.') }}
                    </div>
                    <small class="text-muted">Status Terkonfirmasi / Selesai</small>
                </div>
                <span class="badge rounded-3 p-2" style="background-color: var(--archata-gold); color: var(--archata-green);">
                    <i class="bi bi-cash-coin fs-4"></i>
                </span>
            </div>
        </div>
    </div>
</div>

{{-- 2. Dua Laporan Query Builder (Pertemuan 9) --}}
<div class="row g-4 mb-4">
    {{-- Laporan 1: Reservasi per Bulan --}}
    <div class="col-12 col-lg-6">
        <div class="card card-archata p-4 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0" style="color: var(--archata-green);">Laporan Reservasi per Bulan</h2>
                    <small class="text-muted">Agregasi Query Builder (`groupBy` bulan check-in)</small>
                </div>
                <span class="badge text-bg-light border">6 Bulan Terakhir</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Bulan</th>
                            <th class="text-center">Jumlah Booking</th>
                            <th class="text-end">Pendapatan Valid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporanPerBulan as $row)
                            <tr>
                                <td class="fw-semibold">
                                    {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $row->bulan)->translatedFormat('F Y') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3" style="background-color: var(--archata-green); color: var(--archata-gold);">
                                        {{ $row->jumlah_reservasi }} reservasi
                                    </span>
                                </td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Laporan 2: Pendapatan per Tipe Kamar --}}
    <div class="col-12 col-lg-6">
        <div class="card card-archata p-4 h-100 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-0" style="color: var(--archata-green);">Pendapatan per Tipe Kamar</h2>
                    <small class="text-muted">Agregasi Query Builder (`leftJoin` + `sum` + `count`)</small>
                </div>
                <span class="badge text-bg-light border">Performa Kamar</span>
            </div>

            @php
                $maxPendapatanKamar = max(1, (int) $laporanPerKamar->max('total_pendapatan'));
            @endphp

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tipe Kamar</th>
                            <th class="text-center">Booking / Malam</th>
                            <th class="text-end">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporanPerKamar as $kamar)
                            @php
                                $persen = round(($kamar->total_pendapatan / $maxPendapatanKamar) * 100);
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $kamar->nama }}</div>
                                    <div class="progress mt-1" style="height: 6px; background-color: #eee;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ $persen }}%; background-color: var(--archata-gold);"></div>
                                    </div>
                                </td>
                                <td class="text-center small">
                                    <span class="fw-semibold">{{ $kamar->total_booking }}x</span>
                                    <span class="text-muted">({{ $kamar->total_malam }} malam)</span>
                                </td>
                                <td class="text-end fw-semibold" style="color: var(--archata-green);">
                                    Rp {{ number_format($kamar->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 3. Daftar 5 Reservasi Terbaru --}}
<div class="card card-archata p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-0" style="color: var(--archata-green);">5 Reservasi Terbaru</h2>
            <small class="text-muted">Transaksi terkini yang masuk ke sistem Hotel Archata</small>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-archata btn-sm">
            Lihat Semua Reservasi <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-In / Out</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservasiTerbaru as $booking)
                    @php
                        $badgeClass = match ($booking->status) {
                            'Menunggu pembayaran' => 'bg-secondary',
                            'Menunggu verifikasi' => 'bg-warning text-dark',
                            'Terkonfirmasi' => 'bg-primary',
                            'Selesai' => 'bg-success',
                            'Ditolak', 'Dibatalkan' => 'bg-danger',
                            default => 'bg-dark',
                        };
                    @endphp
                    <tr>
                        <td class="fw-semibold font-monospace small">{{ $booking->kode_reservasi }}</td>
                        <td>
                            <div class="fw-semibold">{{ $booking->nama_tamu }}</div>
                            <div class="small text-muted">{{ $booking->email }}</div>
                        </td>
                        <td>{{ $booking->room->nama ?? '-' }}</td>
                        <td class="small">
                            {{ $booking->check_in->format('d M Y') }} &rarr; {{ $booking->check_out->format('d M Y') }}
                            <div class="text-muted">{{ $booking->jumlah_malam }} malam</div>
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($booking->total, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $badgeClass }}">{{ $booking->status }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.index', ['search' => $booking->kode_reservasi]) }}"
                               class="btn btn-outline-dark btn-sm" title="Lihat Detail Reservasi">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection