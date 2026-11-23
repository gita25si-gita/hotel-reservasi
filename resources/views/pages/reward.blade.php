@extends('layouts.app')

@section('title', 'Archata Reward')

@section('content')
<style>
    .archata-reward-wrapper {
        max-width: 920px;
        margin: 0 auto;
    }
    .archata-saldo-card {
        background: linear-gradient(135deg, #0f2d22 0%, #174132 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 32px 28px;
        position: relative;
        overflow: hidden;
        border-bottom: 4px solid var(--primary);
        height: 100%;
    }
    .archata-saldo-label {
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #c5b38a;
        font-weight: 700;
    }
    .archata-saldo-angka {
        font-size: 3.4rem;
        font-weight: 700;
        line-height: 1.1;
        margin: 12px 0 8px;
        font-family: Georgia, serif;
    }
    .archata-cara-kerja-card {
        background: #ffffff;
        border: 1px solid #eceef1;
        border-radius: 16px;
        padding: 28px 32px;
        height: 100%;
    }
    .archata-step-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(254, 161, 22, 0.14);
        color: var(--primary);
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .archata-riwayat-card {
        background: #ffffff;
        border: 1px solid #eceef1;
        border-radius: 16px;
        padding: 28px 32px;
    }
    .archata-riwayat-item {
        padding: 16px 0;
        border-bottom: 1px solid #f1f3f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }
    .archata-riwayat-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>

<div class="container-xxl py-5">
    <div class="container">
        <div class="archata-reward-wrapper">
            {{-- Judul Halaman sesuai Proposal Halaman 33 --}}
            <div class="mb-4">
                <small class="text-uppercase text-primary fw-bold" style="letter-spacing: 1px;">Program Loyalitas Tamu</small>
                <h1 class="fw-bold mt-1 mb-1">Archata Reward</h1>
                <p class="text-muted mb-0">Kumpulkan poin dari setiap masa menginap dan tukarkan menjadi potongan harga pada pemesanan berikutnya.</p>
            </div>

            {{-- Baris Atas: Kartu Saldo Poin (Kiri) & Cara Kerja (Kanan) --}}
            <div class="row g-4 mb-4">
                {{-- a. Saldo Poin --}}
                <div class="col-md-5">
                    <div class="archata-saldo-card shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <span class="archata-saldo-label">SALDO POIN</span>
                            <div class="archata-saldo-angka">{{ number_format($saldoPoin, 0, ',', '.') }}</div>
                        </div>
                        <div class="pt-2">
                            <span class="badge bg-white bg-opacity-10 text-light fw-normal px-3 py-2 rounded-pill">
                                <i class="fa fa-tag text-primary me-1"></i>
                                Setara potongan Rp {{ number_format($nilaiPotongan, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- b. Cara Kerja (Diselaraskan dengan aturan 1 poin per Rp10.000 sesuai Proposal Halaman 33-34) --}}
                <div class="col-md-7">
                    <div class="archata-cara-kerja-card shadow-sm">
                        <h4 class="fw-bold mb-4">Cara kerja</h4>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="archata-step-num">1</span>
                            <span class="text-body">Menginap di Hotel Archata dan selesaikan proses <strong>check-out</strong>.</span>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="archata-step-num">2</span>
                            <span class="text-body">Dapatkan <strong>1 poin untuk setiap Rp 10.000</strong> dari total biaya menginap.</span>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-0">
                            <span class="archata-step-num">3</span>
                            <span class="text-body">Tukarkan <strong>500 poin menjadi potongan Rp 50.000</strong> saat melakukan pemesanan kamar.</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- c. Riwayat Poin --}}
            <div class="archata-riwayat-card shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Riwayat poin</h4>
                    <span class="text-muted small">{{ count($riwayatPoin) }} aktivitas terakhir</span>
                </div>

                @foreach($riwayatPoin as $item)
                    <div class="archata-riwayat-item">
                        <div>
                            <div class="fw-semibold text-dark">{{ $item['keterangan'] }}</div>
                            <small class="text-muted">{{ $item['tanggal'] }}</small>
                        </div>
                        @if($item['tipe'] === 'masuk')
                            <span class="fw-bold fs-6 text-success">+{{ number_format($item['poin'], 0, ',', '.') }}</span>
                        @else
                            <span class="fw-bold fs-6 text-danger">-{{ number_format($item['poin'], 0, ',', '.') }}</span>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- d. Tombol "Pesan Kamar" sesuai Proposal Halaman 33 --}}
            <div>
                <a href="{{ route('kamar') }}" class="btn btn-primary rounded-3 px-5 py-3 fw-bold shadow-sm">
                    Pesan Kamar <i class="fa fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
