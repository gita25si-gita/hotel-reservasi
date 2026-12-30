@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan Bulanan')

@section('content')
<div class="card-archata p-3 mb-4 no-print">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Pilih bulan</label>
            <input type="month" name="bulan" value="{{ $periode->format('Y-m') }}" class="form-control" onchange="this.form.submit()">
        </div>
        <div class="col-md-8 d-flex gap-2 justify-content-md-end">
            <a href="{{ route('admin.reports.export', ['bulan' => $periode->format('Y-m')]) }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel (CSV)
            </a>
            <button type="button" class="btn btn-archata" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </form>
</div>

<div class="card-archata p-4">
    <div class="text-center mb-4">
        <div class="font-serif fs-2 fw-bold" style="color: var(--archata-green); letter-spacing: 2px;">ARCHATA</div>
        <div class="fw-semibold">Laporan Hotel Bulan {{ $periode->translatedFormat('F Y') }}</div>
        <small class="text-muted">Dicetak {{ now()->translatedFormat('d F Y H:i') }}</small>
    </div>

    <h6 class="fw-bold">Ringkasan</h6>
    <div class="row g-3 mb-4">
        @php
            $kartuLaporan = [
                ['Reservasi', $ringkasan['reservasi'], 'reservasi bulan ini'],
                ['Pendapatan', 'Rp ' . number_format($ringkasan['pendapatan'], 0, ',', '.'), 'status terkonfirmasi / selesai'],
                ['Okupansi', $ringkasan['okupansi'] . '%', 'malam terjual / kapasitas'],
                ['Antar jemput', $ringkasan['antar_jemput'], 'layanan dipakai tamu'],
                ['Ulasan', $ringkasan['ulasan'], 'rating rata-rata ' . ($ringkasan['rating'] ?: '-')],
                ['Poin reward', number_format($ringkasan['poin_masuk'], 0, ',', '.'), number_format($ringkasan['poin_keluar'], 0, ',', '.') . ' poin ditukar'],
            ];
        @endphp
        @foreach($kartuLaporan as [$judul, $nilai, $ket])
        <div class="col-6 col-lg-4">
            <div class="border rounded-3 p-3 h-100">
                <div class="text-muted small text-uppercase fw-semibold">{{ $judul }}</div>
                <div class="fs-4 fw-bold" style="color: var(--archata-green);">{{ $nilai }}</div>
                <small class="text-muted">{{ $ket }}</small>
            </div>
        </div>
        @endforeach
    </div>

    <h6 class="fw-bold">Per Tipe Kamar</h6>
    <div class="table-responsive mb-4">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr><th>Kamar</th><th class="text-center">Reservasi</th><th class="text-center">Malam Terjual</th><th class="text-end">Pendapatan</th></tr>
            </thead>
            <tbody>
                @foreach($perKamar as $row)
                <tr>
                    <td>{{ $row['nama'] }}</td>
                    <td class="text-center">{{ $row['reservasi'] }}</td>
                    <td class="text-center">{{ $row['malam'] }}</td>
                    <td class="text-end">Rp {{ number_format($row['pendapatan'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td>Total</td>
                    <td class="text-center">{{ $perKamar->sum('reservasi') }}</td>
                    <td class="text-center">{{ $perKamar->sum('malam') }}</td>
                    <td class="text-end">Rp {{ number_format($perKamar->sum('pendapatan'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <h6 class="fw-bold">Status Reservasi</h6>
    <div class="d-flex flex-wrap gap-2 mb-4">
        @forelse($perStatus as $status => $jumlah)
            <span class="badge bg-light text-dark border px-3 py-2">{{ $status }}: {{ $jumlah }}</span>
        @empty
            <span class="text-muted small">Belum ada reservasi pada bulan ini.</span>
        @endforelse
    </div>

    <h6 class="fw-bold">Daftar Reservasi</h6>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead class="table-light">
                <tr><th>Kode</th><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th class="text-end">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td class="fw-semibold">{{ $b->kode_reservasi }}</td>
                    <td>{{ $b->nama_tamu }}</td>
                    <td>{{ $b->room->nama ?? '-' }}</td>
                    <td>{{ $b->check_in->format('d/m/Y') }}</td>
                    <td>{{ $b->check_out->format('d/m/Y') }}</td>
                    <td class="text-end">Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                    <td>{{ $b->status }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada reservasi pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
