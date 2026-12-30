@extends('layouts.app')

@section('title', 'Riwayat Reservasi')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Status Pesanan</h6>
            <h1 class="mb-5">Riwayat <span class="text-primary text-uppercase">Reservasi Anda</span></h1>
        </div>

        @if(session('sukses'))
            <div class="alert alert-success text-center mb-4">
                <i class="fa fa-check-circle me-2"></i>{{ session('sukses') }}
            </div>
        @endif
        @if(session('galat'))
            <div class="alert alert-danger text-center mb-4">
                <i class="fa fa-exclamation-circle me-2"></i>{{ session('galat') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-9">
                @forelse($bookings as $booking)
                @php
                    $status = $booking->status;
                    $sudahBayar = in_array($status, ['Menunggu verifikasi', 'Terkonfirmasi', 'Selesai']);
                    $terverifikasi = in_array($status, ['Terkonfirmasi', 'Selesai']);
                    $sudahCheckIn = $terverifikasi && $booking->check_in->lte(now());
                    $selesai = $status === 'Selesai';
                    $gagal = in_array($status, ['Ditolak', 'Dibatalkan']);
                    $langkah = [
                        ['Reservasi dibuat', true, false],
                        ['Bukti pembayaran diunggah', $sudahBayar, $status === 'Menunggu pembayaran'],
                        ['Pembayaran diverifikasi oleh Admin / Resepsionis', $terverifikasi, $status === 'Menunggu verifikasi'],
                        ['Check-in', $sudahCheckIn, $status === 'Terkonfirmasi' && ! $sudahCheckIn],
                        ['Check-out & poin reward', $selesai, $status === 'Terkonfirmasi' && $sudahCheckIn],
                    ];
                @endphp
                <div class="card border-0 shadow-sm p-4 p-md-5 mb-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                        <div>
                            <h4 class="mb-1">{{ $booking->kode_reservasi }} • {{ $booking->room->nama ?? 'Kamar' }}</h4>
                            <p class="text-muted mb-0">
                                Check-in: <strong>{{ $booking->check_in->format('d M Y') }}</strong> —
                                Check-out: <strong>{{ $booking->check_out->format('d M Y') }}</strong>
                                ({{ $booking->jumlah_malam }} malam)
                            </p>
                        </div>
                        <span class="badge {{ $booking->badgeClass() }} fs-6 px-3 py-2">{{ $status }}</span>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Progres Reservasi:</h6>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($langkah as [$label, $selesaiLangkah, $sedangBerjalan])
                            @if($selesaiLangkah)
                                <li class="list-group-item text-success"><i class="fa fa-check-circle me-2"></i>{{ $label }}</li>
                            @elseif($gagal)
                                <li class="list-group-item text-muted"><i class="fa fa-circle me-2"></i>{{ $label }}</li>
                            @elseif($sedangBerjalan)
                                <li class="list-group-item fw-bold"><i class="fa fa-hourglass-half me-2 text-warning"></i>{{ $label }}</li>
                            @else
                                <li class="list-group-item text-muted"><i class="fa fa-circle me-2"></i>{{ $label }}</li>
                            @endif
                        @endforeach
                    </ul>

                    @if($status === 'Menunggu pembayaran')
                        <div class="alert alert-warning">
                            <i class="fa fa-clock me-1"></i>Segera bayar sebelum <strong>{{ $booking->batas_bayar?->translatedFormat('d M Y, H:i') }} WIB</strong>, atau reservasi dibatalkan otomatis.
                        </div>
                        <a href="{{ route('booking.pembayaran', ['kode' => $booking->kode_reservasi]) }}" class="btn btn-primary mb-3">
                            <i class="fa fa-upload me-1"></i>Unggah Bukti Bayar
                        </a>
                    @elseif($status === 'Ditolak')
                        <div class="alert alert-danger">
                            Bukti pembayaran ditolak admin. Silakan unggah ulang bukti transfer yang benar.
                        </div>
                        <a href="{{ route('booking.pembayaran', ['kode' => $booking->kode_reservasi]) }}" class="btn btn-primary mb-3">
                            <i class="fa fa-upload me-1"></i>Unggah Ulang Bukti Bayar
                        </a>
                    @elseif($status === 'Dibatalkan')
                        <div class="alert alert-secondary">Reservasi dibatalkan otomatis karena pembayaran tidak diterima sebelum batas waktu.</div>
                    @elseif($status === 'Menunggu verifikasi')
                        <div class="alert alert-info">Bukti pembayaran sudah diterima dan sedang diperiksa admin.</div>
                    @endif

                    <div class="bg-light p-3 rounded">
                        <div class="d-flex justify-content-between">
                            <span>Total Pembayaran:</span>
                            <strong class="text-primary fs-5">Rp {{ number_format($booking->total, 0, ',', '.') }}</strong>
                        </div>
                        @foreach($booking->addons as $ad)
                            <small class="text-muted d-block">+ {{ $ad->nama }}{{ $ad->jumlah > 1 ? ' ('.$ad->jumlah.' malam)' : '' }}: Rp {{ number_format($ad->subtotal, 0, ',', '.') }}</small>
                        @endforeach
                        @if($booking->biaya_antar_jemput > 0)
                            <small class="text-muted d-block">+ Layanan antar jemput (Rp {{ number_format($booking->biaya_antar_jemput, 0, ',', '.') }})</small>
                        @endif
                        @if($booking->potongan_poin > 0)
                            <small class="text-success d-block">- Diskon tukar 500 poin reward (Rp {{ number_format($booking->potongan_poin, 0, ',', '.') }})</small>
                        @endif
                    </div>
                </div>
                @empty
                <div class="card border-0 shadow-sm p-5 text-center">
                    <p class="text-muted mb-3">Anda belum memiliki reservasi.</p>
                    <div><a href="{{ route('kamar') }}" class="btn btn-primary">Lihat Kamar</a></div>
                </div>
                @endforelse

                <div class="d-flex justify-content-between">
                    <a href="{{ route('home') }}" class="btn btn-dark py-3 px-4">Kembali ke Beranda</a>
                    <button onclick="window.print()" class="btn btn-primary py-3 px-4">
                        <i class="fa fa-print me-2"></i>Cetak Riwayat
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
