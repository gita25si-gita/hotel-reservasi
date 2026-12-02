@extends('layouts.app')

@section('title', 'Kamar')

@section('content')

{{-- ===== Header halaman ===== --}}
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('assets/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Kamar & Suite</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Kamar</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

{{-- ===== Daftar kamar ===== --}}
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Pilihan Kamar Archata</h6>
            <h1 class="mb-3">Jelajahi <span class="text-primary text-uppercase">Kamar & Suite</span> Kami</h1>
            <p class="text-muted mx-auto mb-4" style="max-width: 650px;">
                Setiap kamar di Hotel Archata dirancang untuk menghadirkan kenyamanan mewah di Pekanbaru dengan fasilitas lengkap dan pelayanan pribadi.
            </p>

            {{-- Tombol pemicu tanggal (tertutup secara default, baru terbuka jika diklik) --}}
            <button class="btn btn-white border shadow-sm rounded-pill px-4 py-2 mb-4 d-inline-flex align-items-center gap-3" type="button" data-bs-toggle="collapse" data-bs-target="#panelCekTanggal" aria-expanded="false" aria-controls="panelCekTanggal">
                <span class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="fa fa-calendar-alt"></i>
                </span>
                <span class="fw-semibold text-dark">Periksa Ketersediaan Tanggal</span>
                <i class="fa fa-chevron-down small text-muted"></i>
            </button>
        </div>

        {{-- Panel Tanggal Aesthetic (Tersembunyi sampai tombol di atas diklik) --}}
        <div class="collapse mb-5" id="panelCekTanggal">
            <div class="card border-0 shadow rounded-4 p-4 bg-white mx-auto" style="max-width: 860px;">
                <form action="{{ route('kamar') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">
                                <i class="fa fa-sign-in-alt text-primary me-1"></i> Check-in
                            </label>
                            <input type="date" name="check_in" class="border-0 bg-transparent fw-semibold w-100" style="outline: none;" value="{{ request('check_in', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">
                                <i class="fa fa-sign-out-alt text-primary me-1"></i> Check-out
                            </label>
                            <input type="date" name="check_out" class="border-0 bg-transparent fw-semibold w-100" style="outline: none;" value="{{ request('check_out', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="p-3 bg-light rounded-3 border">
                            <label class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">
                                <i class="fa fa-user-friends text-primary me-1"></i> Tamu
                            </label>
                            <select name="tamu" class="border-0 bg-transparent fw-semibold w-100" style="outline: none;">
                                <option value="1" {{ request('tamu') == '1' ? 'selected' : '' }}>1 Tamu</option>
                                <option value="2" {{ request('tamu', '2') == '2' ? 'selected' : '' }}>2 Tamu</option>
                                <option value="4" {{ request('tamu') == '4' ? 'selected' : '' }}>4 Tamu</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary rounded-3 w-100 py-3 fw-bold">
                            <i class="fa fa-search me-1"></i> Cek
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(request('check_in') && request('check_out'))
            <div class="alert alert-success rounded-pill text-center mb-4 py-2 px-4 mx-auto" style="max-width: 720px;">
                <i class="fa fa-check-circle me-2"></i>
                Kamar tersedia untuk <strong>{{ \Carbon\Carbon::parse(request('check_in'))->format('d M Y') }}</strong> – <strong>{{ \Carbon\Carbon::parse(request('check_out'))->format('d M Y') }}</strong> ({{ request('tamu', 2) }} Tamu)
            </div>
        @endif

        <div class="row g-4">
            @foreach($rooms->values() as $i => $room)
            @php
                $fotoKamar = $room->foto_utama ?: ($room->images->first()->path ?? 'assets/img/room-1.jpg');
                $srcFoto = \Illuminate\Support\Str::startsWith($fotoKamar, 'assets/')
                    ? asset($fotoKamar)
                    : asset('assets/img/' . ltrim($fotoKamar, '/'));
            @endphp
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 0.1 + $i * 0.2 }}s">
                <div class="room-item shadow-sm border rounded-4 overflow-hidden h-100 d-flex flex-column bg-white">
                    <div class="position-relative">
                        <img class="img-fluid w-100" src="{{ $srcFoto }}" alt="{{ $room->nama }}" style="height: 240px; object-fit: cover;">
                        <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded-pill py-1 px-3 ms-4 fw-semibold shadow-sm">
                            Mulai Rp {{ number_format($room->harga, 0, ',', '.') }}/Malam
                        </small>
                    </div>
                    <div class="p-4 mt-2 d-flex flex-column flex-grow-1">
                        <small class="text-uppercase text-muted fw-bold mb-1" style="letter-spacing: 0.8px;">Hotel Archata</small>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0 fw-bold">{{ $room->nama }}</h4>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1">
                                {{ $room->bath }}
                            </span>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-3 text-muted small">
                            <span class="bg-light px-2 py-1 rounded"><i class="fa fa-bed text-primary me-1"></i>{{ $room->bed }}</span>
                            <span class="bg-light px-2 py-1 rounded"><i class="fa fa-vector-square text-primary me-1"></i>{{ $room->ukuran }}</span>
                            <span class="bg-light px-2 py-1 rounded"><i class="fa fa-user-friends text-primary me-1"></i>{{ $room->kapasitas }}</span>
                        </div>
                        <p class="text-body mb-4 flex-grow-1">{{ \Illuminate\Support\Str::limit($room->deskripsi, 115) }}</p>
                        <div class="d-flex justify-content-between gap-2 mt-auto">
                            <a class="btn btn-sm btn-outline-primary rounded-3 py-2 px-3 flex-fill fw-semibold" href="{{ route('kamar.detail', $room->slug) }}">
                                Lihat Detail
                            </a>
                            <a class="btn btn-sm btn-dark rounded-3 py-2 px-3 flex-fill fw-semibold" href="{{ route('booking', ['kamar' => $room->nama, 'check_in' => request('check_in'), 'check_out' => request('check_out')]) }}">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection