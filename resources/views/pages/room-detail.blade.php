@extends('layouts.app')

@section('title', 'Detail Kamar ' . $room['nama'])

@section('content')
<style>
    .archata-detail-wrapper {
        max-width: 920px;
        margin: 0 auto;
    }
    .archata-spec-pill {
        background-color: #f8f9fa;
        border: 1px solid #eceef1;
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .archata-facility-box {
        background: #ffffff;
        border: 1px solid #eceef1;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.2s ease;
    }
    .archata-facility-box:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .archata-facility-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(254, 161, 22, 0.12);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .archata-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        text-align: center;
    }
    .archata-cal-header {
        font-size: 0.75rem;
        font-weight: 700;
        color: #8a94a6;
        text-transform: uppercase;
        padding-bottom: 6px;
    }
    .archata-cal-day {
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.15s ease;
        user-select: none;
    }
    .archata-cal-available {
        background: #ffffff;
        border: 1px solid #e4e7ec;
        color: #1d2939;
        cursor: pointer;
    }
    .archata-cal-available:hover {
        border-color: var(--primary);
        background: rgba(254, 161, 22, 0.08);
        color: var(--primary);
    }
    .archata-cal-booked {
        background: #fee4e2;
        color: #d92d20;
        text-decoration: line-through;
        cursor: not-allowed;
        opacity: 0.75;
    }
    .archata-cal-selected {
        background: var(--primary) !important;
        color: #ffffff !important;
        border-color: var(--primary) !important;
        box-shadow: 0 3px 8px rgba(254, 161, 22, 0.35);
    }
    .archata-date-card {
        background: #ffffff;
        border: 1px solid #e4e7ec;
        border-radius: 12px;
        padding: 12px 14px;
        transition: border-color 0.2s;
    }
    .archata-date-card:focus-within {
        border-color: var(--primary);
    }
    .shopee-review-bar {
        background: #fffcf5;
        border: 1px solid #f5e6c8;
        border-radius: 16px;
        padding: 20px 24px;
    }
    .filter-star-btn.active {
        background-color: var(--primary) !important;
        color: #ffffff !important;
        border-color: var(--primary) !important;
    }
</style>

@php
    $iconMap = [
        'AC'                    => 'fa-snowflake',
        'AC Sentral'            => 'fa-snowflake',
        'Wi-Fi Cepat'           => 'fa-wifi',
        'Wi-Fi Prioritas'       => 'fa-wifi',
        'Smart TV'              => 'fa-tv',
        'Smart TV 43"'          => 'fa-tv',
        'Smart TV 55"'          => 'fa-tv',
        'Meja Kerja'            => 'fa-laptop',
        'Meja Kerja Luas'       => 'fa-laptop',
        'Kamar Mandi Dalam'     => 'fa-shower',
        'Bathtub & Rain Shower' => 'fa-bath',
        'Pembuat Kopi & Teh'    => 'fa-mug-hot',
        'Mini Bar'              => 'fa-glass-martini-alt',
        'Mini Bar Lengkap'      => 'fa-glass-martini-alt',
        'Sofa Santai'           => 'fa-couch',
        'Ruang Tamu Pribadi'    => 'fa-door-open',
        'Akses Lounge'          => 'fa-crown',
    ];
@endphp

<div class="container-xxl py-5">
    <div class="container">
        <div class="archata-detail-wrapper">
            {{-- Tautan kembali --}}
            <div class="mb-4">
                <a href="{{ route('kamar') }}" class="text-decoration-none text-dark fw-semibold d-inline-flex align-items-center gap-2">
                    <span class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fa fa-arrow-left text-primary small"></i>
                    </span>
                    <span>Kembali ke Daftar Kamar</span>
                </a>
            </div>

            {{-- 1. Foto Utama Kamar (Lebar Penuh ke Bawah) --}}
            <div class="rounded-4 overflow-hidden shadow-sm mb-4 position-relative">
                <img src="{{ asset('assets/img/' . $room['img']) }}" alt="{{ $room['nama'] }}" class="img-fluid w-100" style="max-height: 480px; object-fit: cover;">
                <span class="position-absolute top-0 start-0 m-3 badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill text-uppercase" style="letter-spacing: 1px;">
                    {{ $room['kategori'] }}
                </span>
            </div>

            {{-- 2. Judul Kamar & Tombol Rating Klikable ala Shopee --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <h1 class="mb-0 fw-bold">Kamar {{ $room['nama'] }}</h1>
                <button type="button" class="btn btn-light border rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm" data-bs-toggle="collapse" data-bs-target="#collapseUlasanShopee" aria-expanded="false" aria-controls="collapseUlasanShopee">
                    <i class="fa fa-star text-primary"></i>
                    <strong>{{ number_format($room['rating'], 1) }}</strong>
                    <span class="text-muted small">({{ $room['jumlah_ulasan'] }} Ulasan)</span>
                    <i class="fa fa-chevron-down small text-muted ms-1"></i>
                </button>
            </div>

            {{-- 3. Spesifikasi Utama --}}
            <div class="d-flex flex-wrap gap-2 my-4">
                <span class="archata-spec-pill"><i class="fa fa-bed text-primary"></i> {{ $room['kasur'] }}</span>
                <span class="archata-spec-pill"><i class="fa fa-vector-square text-primary"></i> {{ $room['luas'] }}</span>
                <span class="archata-spec-pill"><i class="fa fa-user-friends text-primary"></i> Maks. {{ $room['kapasitas'] }}</span>
                <span class="archata-spec-pill"><i class="fa fa-bath text-primary"></i> {{ $room['bath'] }}</span>
            </div>

            {{-- 4. Penjelasan Kamar --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="mb-2 fw-bold">Tentang Kamar Ini</h5>
                <p class="text-muted mb-0" style="line-height: 1.85;">{{ $room['desc_lengkap'] }}</p>
            </div>

            {{-- 5. Fasilitas Unggulan --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="mb-3 fw-bold">Fasilitas Unggulan</h5>
                <div class="row g-3">
                    @foreach($room['fasilitas'] as $fasilitas)
                        <div class="col-sm-6 col-md-4">
                            <div class="archata-facility-box">
                                <div class="archata-facility-icon">
                                    <i class="fa {{ $iconMap[$fasilitas] ?? 'fa-check' }}"></i>
                                </div>
                                <span class="small fw-semibold text-dark">{{ $fasilitas }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 6. Penilaian & Ulasan Tamu ala Shopee (Tertutup secara default, baru terbuka jika diklik) --}}
            <div class="shopee-review-bar mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-center">
                            <div class="text-primary fw-bold" style="font-size: 1.8rem; line-height: 1;">
                                {{ number_format($room['rating'], 1) }}<span class="fs-6 text-muted fw-normal"> / 5</span>
                            </div>
                            <div class="mt-1">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="fa fa-star text-primary small"></i>
                                @endfor
                            </div>
                        </div>
                        <div class="border-start ps-3">
                            <h6 class="mb-1 fw-bold">Penilaian & Ulasan Tamu</h6>
                            <small class="text-muted">Berdasarkan {{ $room['jumlah_ulasan'] }} ulasan tamu yang telah menginap</small>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUlasanShopee" aria-expanded="false" aria-controls="collapseUlasanShopee">
                        Lihat Semua Ulasan ({{ $room['jumlah_ulasan'] }}) <i class="fa fa-chevron-down ms-1 small"></i>
                    </button>
                </div>

                {{-- Isi Daftar Ulasan (Tersembunyi sampai diklik) --}}
                <div class="collapse mt-4 pt-3 border-top" id="collapseUlasanShopee">
                    {{-- Filter Bintang ala Shopee --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-star-btn active" data-star="all">Semua ({{ $room['jumlah_ulasan'] }})</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-star-btn" data-star="5">5 Bintang</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-star-btn" data-star="4">4 Bintang</button>
                    </div>

                    @foreach($room['ulasan'] as $ulasan)
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white item-ulasan" data-rating="{{ $ulasan['rating'] }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($ulasan['nama'], 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $ulasan['nama'] }}</h6>
                                        <small class="text-muted">{{ $ulasan['tanggal'] }}</small>
                                    </div>
                                </div>
                                <div>
                                    @for($b = 1; $b <= 5; $b++)
                                        <i class="fa fa-star small {{ $b <= $ulasan['rating'] ? 'text-primary' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0 text-body">{{ $ulasan['komentar'] }}</p>

                            @if($ulasan['balasan'])
                                <div class="bg-light p-3 rounded-3 border-start border-primary border-3 mt-3">
                                    <small class="fw-bold text-primary d-block mb-1"><i class="fa fa-reply me-1"></i>Respon Penjual / Hotel Archata:</small>
                                    <small class="text-muted">{{ $ulasan['balasan'] }}</small>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 7. Kartu Reservasi & Pemilihan Tanggal di Bagian Bawah --}}
            <div class="card border-0 shadow rounded-4 p-4 p-md-5 bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold d-block" style="letter-spacing: 0.5px;">Tarif Terbaik</span>
                        <div class="d-flex align-items-baseline gap-1">
                            <h2 class="text-primary fw-bold mb-0">Rp {{ number_format($room['harga'], 0, ',', '.') }}</h2>
                            <span class="text-muted small">/ malam</span>
                        </div>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #d1fae5; color: #065f46;">
                        <i class="fa fa-check-circle me-1"></i>Kamar Tersedia
                    </span>
                </div>

                <p class="small text-muted mb-3">
                    Klik tombol di bawah untuk memilih tanggal check-in, check-out, dan melihat kalender ketersediaan kamar.
                </p>

                {{-- Tombol buka-tutup tanggal & kalender ketersediaan --}}
                <button class="btn btn-outline-dark rounded-3 w-100 py-3 mb-3 d-flex justify-content-between align-items-center px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTanggalDetail" aria-expanded="false" aria-controls="collapseTanggalDetail">
                    <span class="fw-semibold"><i class="fa fa-calendar-alt text-primary me-2"></i>Pilih Tanggal Menginap & Cek Kalender</span>
                    <i class="fa fa-chevron-down small text-muted"></i>
                </button>

                {{-- Panel Kalender & Rencana Masa Menginap (Tersembunyi awalnya) --}}
                <div class="collapse" id="collapseTanggalDetail">
                    <div class="p-4 bg-light rounded-4 mb-4 border">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="archata-date-card">
                                    <label class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">
                                        <i class="fa fa-sign-in-alt text-primary me-1"></i> Check-in
                                    </label>
                                    <input type="date" id="detail_checkin" class="border-0 p-0 w-100 fw-semibold bg-transparent" style="outline: none;" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="archata-date-card">
                                    <label class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">
                                        <i class="fa fa-sign-out-alt text-primary me-1"></i> Check-out
                                    </label>
                                    <input type="date" id="detail_checkout" class="border-0 p-0 w-100 fw-semibold bg-transparent" style="outline: none;" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-white rounded-3 px-3 py-2 mb-3 border">
                            <span class="small text-muted">Durasi menginap</span>
                            <span class="badge bg-primary rounded-pill px-3 py-2" id="info-malam">1 Malam</span>
                        </div>

                        {{-- Grid Kalender 7 Kolom (Min - Sab) --}}
                        <div class="bg-white p-3 p-md-4 rounded-3 border">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-dark">{{ now()->translatedFormat('F Y') }}</span>
                                <small class="text-muted">Klik tanggal tersedia untuk memilih</small>
                            </div>

                            <div class="archata-calendar-grid mb-3">
                                @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $hari)
                                    <div class="archata-cal-header">{{ $hari }}</div>
                                @endforeach

                                @for($kosong = 0; $kosong < now()->startOfMonth()->dayOfWeek; $kosong++)
                                    <div></div>
                                @endfor

                                @for($tgl = 1; $tgl <= now()->daysInMonth; $tgl++)
                                    @php
                                        $penuh = in_array($tgl, $room['tanggal_terisi']);
                                        $dateStr = now()->format('Y-m-') . str_pad($tgl, 2, '0', STR_PAD_LEFT);
                                    @endphp
                                    <div class="archata-cal-day {{ $penuh ? 'archata-cal-booked' : 'archata-cal-available' }}"
                                         data-date="{{ $dateStr }}"
                                         title="{{ $penuh ? 'Tanggal sudah terisi' : 'Tersedia - Klik untuk pilih check-in' }}">
                                        {{ $tgl }}
                                    </div>
                                @endfor
                            </div>

                            <div class="d-flex justify-content-center gap-4 pt-2 border-top small">
                                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle border d-inline-block" style="width: 11px; height: 11px; background: #fff;"></span> Tersedia</span>
                                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width: 11px; height: 11px; background: var(--primary);"></span> Dipilih</span>
                                <span class="d-inline-flex align-items-center gap-1"><span class="rounded-circle d-inline-block" style="width: 11px; height: 11px; background: #fee4e2;"></span> Terisi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('booking', ['kamar' => $room['nama']]) }}" id="btnReservasiDetail" class="btn btn-primary rounded-3 w-100 py-3 fw-bold shadow-sm">
                    Reservasi Kamar Ini <i class="fa fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    const inputIn = document.getElementById('detail_checkin');
    const inputOut = document.getElementById('detail_checkout');
    const btnReservasi = document.getElementById('btnReservasiDetail');
    const infoMalam = document.getElementById('info-malam');
    const baseUrl = "{{ route('booking', ['kamar' => $room['nama']]) }}";

    function updateKalenderDanLink() {
        const dIn = new Date(inputIn.value);
        const dOut = new Date(inputOut.value);
        let malam = Math.round((dOut - dIn) / (1000 * 60 * 60 * 24));
        if (isNaN(malam) || malam < 1) malam = 1;

        infoMalam.innerText = malam + ' Malam';
        btnReservasi.href = `${baseUrl}&check_in=${inputIn.value}&check_out=${inputOut.value}`;

        document.querySelectorAll('.archata-cal-available').forEach(el => {
            const tgl = el.getAttribute('data-date');
            if (tgl === inputIn.value || tgl === inputOut.value) {
                el.classList.add('archata-cal-selected');
            } else {
                el.classList.remove('archata-cal-selected');
            }
        });
    }

    document.querySelectorAll('.archata-cal-available').forEach(el => {
        el.addEventListener('click', function () {
            const selectedDate = this.getAttribute('data-date');
            inputIn.value = selectedDate;

            const nextDay = new Date(selectedDate);
            nextDay.setDate(nextDay.getDate() + 1);
            inputOut.value = nextDay.toISOString().split('T')[0];

            updateKalenderDanLink();
        });
    });

    // Filter bintang ulasan ala Shopee
    document.querySelectorAll('.filter-star-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-star-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const targetStar = this.getAttribute('data-star');
            document.querySelectorAll('.item-ulasan').forEach(item => {
                if (targetStar === 'all' || item.getAttribute('data-rating') === targetStar) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    inputIn.addEventListener('change', updateKalenderDanLink);
    inputOut.addEventListener('change', updateKalenderDanLink);
    window.addEventListener('DOMContentLoaded', updateKalenderDanLink);
</script>
@endsection
