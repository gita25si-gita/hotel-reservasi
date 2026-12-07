@extends('layouts.app')

@section('title', 'Kamar')

@section('content')

{{-- ===== Header halaman ===== --}}
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('img/carousel-1.jpg') }}');">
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
            <p class="text-muted mx-auto mb-5" style="max-width: 650px;">
                Setiap kamar di Hotel Archata dirancang untuk menghadirkan kenyamanan mewah di Pekanbaru dengan fasilitas lengkap dan pelayanan pribadi.
            </p>
        </div>

        <div class="row g-4">
            @php
                $daftarKamar = $rooms->isNotEmpty() ? $rooms->values() : collect([
                    (object) [
                        'nama'       => 'Standard',
                        'slug'       => 'standard',
                        'harga'      => 850000,
                        'bath'       => '1 Kamar Mandi',
                        'bed'        => '1 King / Twin Bed',
                        'ukuran'     => '28 m²',
                        'kapasitas'  => '2 Dewasa',
                        'deskripsi'  => 'Kamar elegan bernuansa hangat dengan pencahayaan lembut, tempat tidur nyaman, dan fasilitas modern untuk peristirahatan Anda.',
                        'foto_utama' => 'img/room-1.jpg',
                        'images'     => collect(),
                    ],
                    (object) [
                        'nama'       => 'Deluxe',
                        'slug'       => 'deluxe',
                        'harga'      => 1250000,
                        'bath'       => '1 Kamar Mandi',
                        'bed'        => '1 King Bed',
                        'ukuran'     => '38 m²',
                        'kapasitas'  => '2 Dewasa, 1 Anak',
                        'deskripsi'  => 'Kamar lebih luas dengan balkon pribadi, area duduk santai, dan pemandangan taman tropis Hotel Archata yang menenangkan.',
                        'foto_utama' => 'img/room-2.jpg',
                        'images'     => collect(),
                    ],
                    (object) [
                        'nama'       => 'Suite',
                        'slug'       => 'suite',
                        'harga'      => 2800000,
                        'bath'       => 'Bathtub & Rain Shower',
                        'bed'        => '1 Super King Bed',
                        'ukuran'     => '65 m²',
                        'kapasitas'  => '3 Dewasa, 2 Anak',
                        'deskripsi'  => 'Suite eksklusif dengan ruang tamu terpisah, bathtub mewah, akses lounge pribadi, dan layanan kamar prioritas.',
                        'foto_utama' => 'img/room-3.jpg',
                        'images'     => collect(),
                    ],
                ]);
            @endphp

            @foreach($daftarKamar as $i => $room)
            @php
                $fotoKamar = $room->foto_utama ?: ($room->images->first()->path ?? 'img/room-1.jpg');
                $fotoKamar = preg_replace('#^assets/#', '', ltrim($fotoKamar, '/'));
                $srcFoto = \Illuminate\Support\Str::startsWith($fotoKamar, 'img/')
                    ? asset($fotoKamar)
                    : (\Illuminate\Support\Str::startsWith($fotoKamar, 'storage/')
                        ? asset($fotoKamar)
                        : asset('img/' . $fotoKamar));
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
                            <a class="btn btn-sm btn-dark rounded-3 py-2 px-3 flex-fill fw-semibold" href="{{ route('booking', ['kamar' => $room->nama]) }}">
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