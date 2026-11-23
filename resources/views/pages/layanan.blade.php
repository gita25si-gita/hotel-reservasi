@extends('layouts.app')

@section('title', 'Layanan & Fasilitas')

@section('content')
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('assets/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center py-4">
            <h1 class="display-4 text-white mb-3 animated slideInDown">Layanan & Fasilitas</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Layanan</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="section-title text-center text-primary text-uppercase">Fasilitas Hotel Archata</h6>
            <h1 class="mb-3">Nikmati <span class="text-primary text-uppercase">Layanan</span> Terbaik Kami</h1>
            <p class="text-muted mx-auto" style="max-width: 680px;">
                Hotel Archata Pekanbaru menghadirkan beragam fasilitas berkelas untuk melengkapi kenyamanan istirahat, kuliner, relaksasi, maupun penyelenggaraan acara istimewa Anda.
            </p>
        </div>

        <div class="row g-5">
            @foreach($layananList as $index => $item)
                <div class="col-12" id="{{ $item['id'] }}" style="scroll-margin-top: 100px;">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="row g-0 align-items-stretch {{ $index % 2 === 1 ? 'flex-md-row-reverse' : '' }}">
                            <div class="col-md-5">
                                <img src="{{ asset('assets/img/' . $item['img']) }}" alt="{{ $item['nama'] }}" class="img-fluid w-100 h-100" style="min-height: 360px; object-fit: cover;">
                            </div>
                            <div class="col-md-7 p-4 p-lg-5 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-inline-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill mb-3">
                                        <i class="fa {{ $item['ikon'] }} text-primary small"></i>
                                        <small class="text-uppercase fw-bold text-primary" style="letter-spacing: 0.8px;">{{ $item['kategori'] }}</small>
                                    </div>
                                    <h2 class="fw-bold mb-3">{{ $item['nama'] }}</h2>
                                    <p class="text-muted mb-4" style="line-height: 1.85;">{{ $item['deskripsi'] }}</p>

                                    {{-- Sorotan Fasilitas --}}
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        @foreach($item['sorotan'] as $poin)
                                            <span class="badge bg-light text-dark border px-3 py-2 fw-normal rounded-pill">
                                                <i class="fa fa-check-circle text-primary me-1"></i> {{ $poin }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="pt-3 border-top d-flex flex-wrap justify-content-between gap-2 small text-muted">
                                    <span><i class="fa fa-clock text-primary me-2"></i><strong>Jam Operasional:</strong> {{ $item['jam'] }}</span>
                                    <span><i class="fa fa-map-marker-alt text-primary me-2"></i><strong>Lokasi:</strong> {{ $item['lokasi'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tombol Kembali ke Beranda di Bagian Akhir --}}
        <div class="text-center mt-5 pt-3">
            <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                <i class="fa fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
