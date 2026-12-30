@extends('layouts.admin')

@section('title', 'Ulasan Tamu')
@section('page-title', 'Ulasan Tamu')

@section('content')
{{-- Rekap untuk evaluasi manajemen --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card-archata p-3 h-100">
            <div class="text-muted small text-uppercase fw-semibold">Rating Rata-rata</div>
            <div class="fs-2 fw-bold" style="color: var(--archata-green);">
                {{ $rekap['rata_rata'] ?: '-' }} <i class="bi bi-star-fill fs-5" style="color: var(--archata-gold);"></i>
            </div>
            <small class="text-muted">Dari ulasan yang tampil</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-archata p-3 h-100">
            <div class="text-muted small text-uppercase fw-semibold">Total Ulasan</div>
            <div class="fs-2 fw-bold" style="color: var(--archata-green);">{{ $rekap['total'] }}</div>
            <small class="text-muted">{{ $rekap['disembunyikan'] }} disembunyikan</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-archata p-3 h-100">
            <div class="text-muted small text-uppercase fw-semibold">Belum Dibalas</div>
            <div class="fs-2 fw-bold text-warning">{{ $rekap['belum_dibalas'] }}</div>
            <small class="text-muted">Perlu tanggapan hotel</small>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-archata p-3 h-100">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Sebaran Bintang</div>
            @foreach($sebaran as $bintang => $jumlah)
                @php $persen = $rekap['total'] ? round($jumlah / $rekap['total'] * 100) : 0; @endphp
                <div class="d-flex align-items-center gap-2" style="font-size: .78rem;">
                    <span style="width: 22px;">{{ $bintang }}<i class="bi bi-star-fill ms-1" style="color: var(--archata-gold);"></i></span>
                    <div class="progress flex-grow-1" style="height: 6px;">
                        <div class="progress-bar" style="width: {{ $persen }}%; background-color: var(--archata-green);"></div>
                    </div>
                    <span class="text-muted" style="width: 22px; text-align: right;">{{ $jumlah }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card-archata p-4">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="room_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua tipe kamar</option>
                @foreach($rooms as $r)
                    <option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>{{ $r->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="rating" class="form-select" onchange="this.form.submit()">
                <option value="">Semua bintang</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }} bintang</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="tampil" @selected(request('status') === 'tampil')>Tampil</option>
                <option value="disembunyikan" @selected(request('status') === 'disembunyikan')>Disembunyikan</option>
            </select>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    @forelse($reviews as $review)
    <div class="border rounded-3 p-3 mb-3 {{ $review->is_hidden ? 'bg-light' : '' }}">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <div class="fw-semibold">
                    {{ $review->user->name ?? $review->booking->nama_tamu ?? 'Tamu' }}
                    @if($review->is_hidden)
                        <span class="badge bg-secondary ms-1">Disembunyikan</span>
                    @endif
                </div>
                <small class="text-muted">
                    {{ $review->room->nama ?? '-' }} &bull; {{ $review->created_at->translatedFormat('d M Y') }}
                    @if($review->booking) &bull; {{ $review->booking->kode_reservasi }} @endif
                </small>
            </div>
            <div style="color: var(--archata-gold);" title="{{ $review->rating }} dari 5">
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
        </div>

        <p class="mt-2 mb-2">{{ $review->komentar ?: 'Tamu tidak menulis komentar.' }}</p>

        @if($review->balasan)
            <div class="rounded-3 p-3 mb-2" style="background: var(--archata-cream); border-left: 3px solid var(--archata-gold);">
                <small class="fw-semibold" style="color: var(--archata-green);">
                    <i class="bi bi-reply-fill me-1"></i>Balasan Hotel Archata
                    @if($review->dibalas_at)<span class="text-muted fw-normal">&bull; {{ $review->dibalas_at->translatedFormat('d M Y') }}</span>@endif
                </small>
                <div class="small mt-1">{{ $review->balasan }}</div>
            </div>
        @endif

        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#balas-{{ $review->id }}">
                <i class="bi bi-reply me-1"></i>{{ $review->balasan ? 'Ubah Balasan' : 'Balas' }}
            </button>
            <form action="{{ route('admin.reviews.visibility', $review) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm {{ $review->is_hidden ? 'btn-outline-success' : 'btn-outline-danger' }}">
                    <i class="bi {{ $review->is_hidden ? 'bi-eye' : 'bi-eye-slash' }} me-1"></i>{{ $review->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                </button>
            </form>
        </div>

        <div class="collapse mt-3 @if($errors->has('balasan') && old('review_id') == $review->id) show @endif" id="balas-{{ $review->id }}">
            <form action="{{ route('admin.reviews.reply', $review) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="review_id" value="{{ $review->id }}">
                <textarea name="balasan" rows="3" class="form-control @if($errors->has('balasan') && old('review_id') == $review->id) is-invalid @endif"
                          placeholder="Tulis balasan resmi hotel untuk tamu...">{{ old('review_id') == $review->id ? old('balasan') : $review->balasan }}</textarea>
                @if($errors->has('balasan') && old('review_id') == $review->id)
                    <div class="invalid-feedback">{{ $errors->first('balasan') }}</div>
                @endif
                <button type="submit" class="btn btn-archata btn-sm mt-2">Kirim Balasan</button>
            </form>
        </div>
    </div>
    @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
            Belum ada ulasan dari tamu.
        </div>
    @endforelse

    <div class="mt-3">{{ $reviews->links() }}</div>
</div>
@endsection
