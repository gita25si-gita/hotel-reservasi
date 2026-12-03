@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<!-- Carousel Start -->
<div class="hero-beranda-wrapper">
    <div id="header-carousel" class="carousel slide carousel-fade hero-beranda-carousel" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="hover">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="hero-beranda-img" src="{{ asset('assets/img/carousel-1.jpg') }}" alt="Lobi dan Arsitektur Mewah Hotel Archata Pekanbaru">
                <div class="hero-beranda-overlay">
                    <div class="container">
                        <div class="hero-beranda-content wow fadeInUp" data-wow-delay="0.1s">
                            <span class="hero-beranda-eyebrow">Selamat Datang di Hotel Archata</span>
                            <h1 class="hero-beranda-title">Ketenangan &amp; Kemewahan <em>Pilihan Anda</em></h1>
                            <p class="hero-beranda-subtitle">
                                Nikmati kenyamanan menginap di jantung kota Pekanbaru dengan pelayanan hangat dan reservasi online yang cepat.
                            </p>
                            <div class="hero-beranda-actions">
                                <a href="{{ route('kamar') }}" class="btn btn-hero-primary">Lihat Kamar</a>
                                <a href="{{ route('booking') }}" class="btn btn-hero-ghost">Pesan Kamar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img class="hero-beranda-img" src="{{ asset('assets/img/carousel-2.jpg') }}" alt="Suasana Kamar dan Fasilitas Eksklusif Hotel Archata">
                <div class="hero-beranda-overlay">
                    <div class="container">
                        <div class="hero-beranda-content">
                            <span class="hero-beranda-eyebrow">Selamat Datang di Hotel Archata</span>
                            <h1 class="hero-beranda-title">Pengalaman Menginap <em>Tak Terlupakan</em></h1>
                            <p class="hero-beranda-subtitle">
                                Kamar elegan, hidangan istimewa, dan akses mudah ke pusat bisnis maupun bandara untuk perjalanan Anda.
                            </p>
                            <div class="hero-beranda-actions">
                                <a href="{{ route('kamar') }}" class="btn btn-hero-primary">Lihat Kamar</a>
                                <a href="{{ route('booking') }}" class="btn btn-hero-ghost">Pesan Kamar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Indikator garis tipis emas & tombol panah kecil --}}
        <div class="hero-carousel-controls">
            <div class="container">
                <div class="hero-controls-inner">
                    <div class="carousel-indicators hero-indicators">
                        <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    </div>
                    <button class="hero-nav-btn" type="button" data-bs-target="#header-carousel" data-bs-slide="prev" aria-label="Slide sebelumnya">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <button class="hero-nav-btn" type="button" data-bs-target="#header-carousel" data-bs-slide="next" aria-label="Slide berikutnya">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->
            


<!-- Booking Start -->
<div id="booking" class="hero-booking-bar wow fadeInUp" data-wow-delay="0.2s">
    <div class="container">
        <div class="hero-booking-card">
            <form action="{{ route('booking') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3 col-md-6 col-6">
                        <label for="hero_check_in" class="hero-field-label">
                            <i class="fa fa-calendar-alt"></i> Check-in
                        </label>
                        <input type="date"
                               id="hero_check_in"
                               name="check_in"
                               class="form-control"
                               value="{{ date('Y-m-d') }}"
                               min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-lg-3 col-md-6 col-6">
                        <label for="hero_check_out" class="hero-field-label">
                            <i class="fa fa-calendar-check"></i> Check-out
                        </label>
                        <input type="date"
                               id="hero_check_out"
                               name="check_out"
                               class="form-control"
                               value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <label for="hero_dewasa" class="hero-field-label">
                            <i class="fa fa-user"></i> Dewasa
                        </label>
                        <select id="hero_dewasa" name="dewasa" class="form-select">
                            <option value="1">1 Dewasa</option>
                            <option value="2" selected>2 Dewasa</option>
                            <option value="3">3 Dewasa</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <label for="hero_anak" class="hero-field-label">
                            <i class="fa fa-child"></i> Anak
                        </label>
                        <select id="hero_anak" name="anak" class="form-select">
                            <option value="0" selected>Tanpa Anak</option>
                            <option value="1">1 Anak</option>
                            <option value="2">2 Anak</option>
                            <option value="3">3 Anak</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <button type="submit" class="btn btn-primary btn-hero-search w-100">
                            Cek Kamar <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Booking End -->


<!-- About Start -->
<div id="tentang" class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h6 class="section-title text-start text-primary text-uppercase">Tentang Kami</h6>
                <h1 class="mb-4">Selamat Datang di <span class="text-primary text-uppercase">Archata</span></h1>
                <p class="mb-4">Archata menyediakan layanan reservasi kamar yang cepat, akurat, dan terintegrasi. Tamu dapat memeriksa ketersediaan kamar dan memesan secara mandiri, sementara pengelola hotel dapat memantau seluruh data reservasi dalam satu sistem.</p>
                <div class="row g-3 pb-4">
                    <div class="col-sm-4 wow fadeIn" data-wow-delay="0.1s">
                        <div class="border rounded p-1">
                            <div class="border rounded text-center p-4">
                                <i class="fa fa-hotel fa-2x text-primary mb-2"></i>
                                <h2 class="mb-1" data-toggle="counter-up">50</h2>
                                <p class="mb-0">Kamar</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 wow fadeIn" data-wow-delay="0.3s">
                        <div class="border rounded p-1">
                            <div class="border rounded text-center p-4">
                                <i class="fa fa-users-cog fa-2x text-primary mb-2"></i>
                                <h2 class="mb-1" data-toggle="counter-up">20</h2>
                                <p class="mb-0">Staf</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 wow fadeIn" data-wow-delay="0.5s">
                        <div class="border rounded p-1">
                            <div class="border rounded text-center p-4">
                                <i class="fa fa-users fa-2x text-primary mb-2"></i>
                                <h2 class="mb-1" data-toggle="counter-up">1000</h2>
                                <p class="mb-0">Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary py-3 px-5 mt-2" href="#kamar">Lihat Selengkapnya</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.1s" src="{{ asset('assets/img/about-1.jpg') }}" style="margin-top: 25%;">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.3s" src="{{ asset('assets/img/about-2.jpg') }}">
                    </div>
                    <div class="col-6 text-end">
                        <img class="img-fluid rounded w-50 wow zoomIn" data-wow-delay="0.5s" src="{{ asset('assets/img/about-3.jpg') }}">
                    </div>
                    <div class="col-6 text-start">
                        <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.7s" src="{{ asset('assets/img/about-4.jpg') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->


<!-- Room Start -->
<div id="kamar" class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Kamar Kami</h6>
            <h1 class="mb-5">Jelajahi <span class="text-primary text-uppercase">Kamar</span> Kami</h1>
        </div>
        <div class="row g-4">
            {{-- Data sementara (statis). Nanti diganti data dari database --}}
            @php
                $rooms = [
                    ['img' => 'room-1.jpg', 'nama' => 'Standard', 'harga' => 850000,  'delay' => '0.1s'],
                    ['img' => 'room-2.jpg', 'nama' => 'Deluxe',   'harga' => 1250000, 'delay' => '0.3s'],
                    ['img' => 'room-3.jpg', 'nama' => 'Suite',    'harga' => 2800000, 'delay' => '0.6s'],
                ];
            @endphp

            @foreach($rooms as $room)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ $room['delay'] }}">
                <div class="room-item shadow rounded overflow-hidden">
                    <div class="position-relative">
                        <img class="img-fluid" src="{{ asset('assets/img/' . $room['img']) }}" alt="{{ $room['nama'] }}">
                        <small class="position-absolute start-0 top-100 translate-middle-y bg-primary text-white rounded py-1 px-3 ms-4">Rp {{ number_format($room['harga'], 0, ',', '.') }}/Malam</small>
                    </div>
                    <div class="p-4 mt-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="mb-0">{{ $room['nama'] }}</h5>
                            <div class="ps-2">
                                @for($i = 0; $i < 5; $i++)
                                    <small class="fa fa-star text-primary"></small>
                                @endfor
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <small class="border-end me-3 pe-3"><i class="fa fa-bed text-primary me-2"></i>2 Kasur</small>
                            <small class="border-end me-3 pe-3"><i class="fa fa-bath text-primary me-2"></i>1 Kamar Mandi</small>
                            <small><i class="fa fa-wifi text-primary me-2"></i>Wifi</small>
                        </div>
                        <p class="text-body mb-3">Kamar nyaman dengan fasilitas lengkap untuk menunjang kenyamanan menginap Anda.</p>
                        <div class="d-flex justify-content-between">
                            <a class="btn btn-sm btn-primary rounded py-2 px-4" href="{{ route('kamar') }}">Detail</a>
                            <a class="btn btn-sm btn-dark rounded py-2 px-4" href="{{ route('booking', ['kamar' => $room['nama']]) }}">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Room End -->


<!-- Service Start -->
<div id="layanan" class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">Layanan Kami</h6>
            <h1 class="mb-5">Jelajahi <span class="text-primary text-uppercase">Layanan</span> Kami</h1>
        </div>

        <div class="row g-4">
            @php
                $layanan = [
                    [
                        'ikon'  => 'fa-glass-cheers',
                        'nama'  => 'Ballroom',
                        'delay' => '0.1s',
                        'anchor'=> 'ballroom',
                        'desc'  => 'Ruang perjamuan dan pertemuan eksklusif untuk pernikahan, seminar, maupun acara istimewa Anda.',
                    ],
                    [
                        'ikon'  => 'fa-utensils',
                        'nama'  => 'Restoran',
                        'delay' => '0.2s',
                        'anchor'=> 'restoran',
                        'desc'  => 'Menyajikan hidangan lokal dan internasional dengan bahan segar pilihan dan pelayanan hangat.',
                    ],
                    [
                        'ikon'  => 'fa-spa',
                        'nama'  => 'Spa',
                        'delay' => '0.3s',
                        'anchor'=> 'spa',
                        'desc'  => 'Nikmati perawatan tubuh, pijat aromaterapi, dan relaksasi di lingkungan yang tenang dan damai.',
                    ],
                    [
                        'ikon'  => 'fa-swimmer',
                        'nama'  => 'Kolam Renang',
                        'delay' => '0.4s',
                        'anchor'=> 'kolam-renang',
                        'desc'  => 'Berenang dengan suasana tenang dan pemandangan taman tropis yang memanjakan mata.',
                    ],
                ];
            @endphp

            @foreach($layanan as $item)
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="{{ $item['delay'] }}">
                <a class="service-item rounded" href="{{ route('layanan') }}#{{ $item['anchor'] }}">
                    <div class="service-icon bg-transparent border rounded p-1">
                        <div class="w-100 h-100 border rounded d-flex align-items-center justify-content-center">
                            <i class="fa {{ $item['ikon'] }} fa-2x text-primary"></i>
                        </div>
                    </div>
                    <h5 class="mb-3">{{ $item['nama'] }}</h5>
                    <p class="text-body mb-0">{{ $item['desc'] }}</p>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Service End -->

<script>
    (function () {
        const heroCheckIn = document.getElementById('hero_check_in');
        const heroCheckOut = document.getElementById('hero_check_out');

        if (heroCheckIn && heroCheckOut) {
            heroCheckIn.addEventListener('change', function () {
                if (!this.value) return;
                const besok = new Date(this.value + 'T00:00:00');
                besok.setDate(besok.getDate() + 1);
                const minCheckout = besok.toISOString().split('T')[0];
                heroCheckOut.min = minCheckout;
                if (!heroCheckOut.value || heroCheckOut.value < minCheckout) {
                    heroCheckOut.value = minCheckout;
                }
            });
        }
    })();
</script>

@endsection