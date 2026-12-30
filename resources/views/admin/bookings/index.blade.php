@extends('layouts.admin')

@section('title', 'Kelola Reservasi')
@section('page-title', 'Kelola Reservasi & Pembayaran')

@section('content')
<div class="card-archata p-4">
    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Cari kode reservasi, nama tamu, atau email...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">— Semua Status —</option>
                @foreach(['Menunggu pembayaran', 'Menunggu verifikasi', 'Terkonfirmasi', 'Selesai', 'Ditolak', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-archata w-100">
                <i class="bi bi-search me-1"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <!-- Tabel Reservasi -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Tipe Kamar</th>
                    <th>Check-In / Out</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td class="fw-bold text-success">{{ $booking->kode_reservasi }}</td>
                    <td>
                        <div class="fw-semibold">{{ $booking->nama_tamu }}</div>
                        <small class="text-muted">{{ $booking->email }} • {{ $booking->no_hp }}</small>
                    </td>
                    <td>{{ $booking->room->nama ?? '-' }}</td>
                    <td>
                        <div>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</div>
                        <small class="text-muted">s/d {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }} ({{ $booking->jumlah_malam }} malam)</small>
                    </td>
                    <td class="fw-semibold">Rp {{ number_format($booking->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $booking->badgeClass() }}">{{ $booking->status }}</span>
                    </td>
                    <td class="text-end">
                        @if($booking->status === 'Menunggu verifikasi')
                            @if($booking->bukti_bayar)
                                <a href="{{ asset('assets/bukti_bayar/' . basename($booking->bukti_bayar)) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-image me-1"></i>Bukti
                                </a>
                            @endif
                            <form action="{{ route('admin.bookings.verifikasi', $booking) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="aksi" value="terima">
                                <button class="btn btn-sm btn-success" onclick="return confirm('Verifikasi pembayaran {{ $booking->kode_reservasi }}?')">
                                    <i class="bi bi-check-lg me-1"></i>Terima
                                </button>
                            </form>
                            <form action="{{ route('admin.bookings.verifikasi', $booking) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="aksi" value="tolak">
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak bukti pembayaran {{ $booking->kode_reservasi }}?')">
                                    <i class="bi bi-x-lg me-1"></i>Tolak
                                </button>
                            </form>
                        @else
                            <small class="text-muted d-block mb-1">
                                @switch($booking->status)
                                    @case('Menunggu pembayaran') Menunggu tamu membayar @break
                                    @case('Terkonfirmasi') Otomatis selesai setelah check-out @break
                                    @case('Selesai') Check-out selesai @break
                                    @case('Ditolak') Menunggu tamu unggah ulang @break
                                    @default Batal otomatis (lewat batas bayar)
                                @endswitch
                            </small>
                        @endif
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data reservasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
</div>
@endsection