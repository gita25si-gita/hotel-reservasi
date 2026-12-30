@extends('layouts.admin')

@section('title', 'Detail Reservasi')
@section('page-title', 'Detail Reservasi ' . $booking->kode_reservasi)

@section('content')
<a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary mb-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-archata p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-0">{{ $booking->kode_reservasi }}</h5>
                    <small class="text-muted">Dibuat {{ $booking->created_at?->translatedFormat('d M Y H:i') }}</small>
                </div>
                <span class="badge bg-secondary fs-6">{{ $booking->status }}</span>
            </div>
            <dl class="row mb-0">
                <dt class="col-sm-4">Nama tamu</dt><dd class="col-sm-8">{{ $booking->nama_tamu }}</dd>
                <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $booking->email }}</dd>
                <dt class="col-sm-4">No. HP / WA</dt><dd class="col-sm-8">{{ $booking->no_hp }}</dd>
                <dt class="col-sm-4">Kamar</dt><dd class="col-sm-8">{{ $booking->room->nama ?? '-' }}</dd>
                <dt class="col-sm-4">Check-in</dt><dd class="col-sm-8">{{ $booking->check_in->translatedFormat('d M Y') }}</dd>
                <dt class="col-sm-4">Check-out</dt><dd class="col-sm-8">{{ $booking->check_out->translatedFormat('d M Y') }} ({{ $booking->jumlah_malam }} malam)</dd>
                <dt class="col-sm-4">Tamu</dt><dd class="col-sm-8">{{ $booking->dewasa }} dewasa, {{ $booking->anak }} anak</dd>
                <dt class="col-sm-4">Permintaan</dt><dd class="col-sm-8">{{ $booking->permintaan ?: '-' }}</dd>
            </dl>
            <hr>
            <div class="d-flex justify-content-between small"><span>Harga kamar ({{ $booking->jumlah_malam }} malam x Rp {{ number_format($booking->harga_per_malam, 0, ',', '.') }})</span><span>Rp {{ number_format($booking->harga_per_malam * $booking->jumlah_malam, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between small"><span>Antar jemput</span><span>Rp {{ number_format($booking->biaya_antar_jemput, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between small"><span>Potongan poin</span><span>- Rp {{ number_format($booking->potongan_poin, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span>Rp {{ number_format($booking->total, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-archata p-4 mb-4">
            <h6 class="fw-bold mb-3">Bukti Pembayaran</h6>
            @if($booking->bukti_bayar)
                @php $bukti = asset('assets/bukti_bayar/' . basename($booking->bukti_bayar)); @endphp
                <a href="{{ $bukti }}" target="_blank">
                    <img src="{{ $bukti }}" alt="Bukti bayar" class="img-fluid rounded border">
                </a>
            @else
                <div class="text-muted small">Tamu belum mengunggah bukti pembayaran.</div>
            @endif
        </div>

        <div class="card-archata p-4">
            <h6 class="fw-bold mb-3">Verifikasi / Ubah Status</h6>
            <form action="{{ route('admin.bookings.updateStatus', $booking) }}" method="POST" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select">
                    @foreach(['Menunggu pembayaran', 'Menunggu verifikasi', 'Terkonfirmasi', 'Selesai', 'Ditolak'] as $st)
                        <option value="{{ $st }}" @selected($booking->status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button class="btn btn-archata">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
