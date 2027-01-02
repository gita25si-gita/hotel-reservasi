@extends('layouts.admin')

@section('title', $user->name)
@section('page-title', 'Detail Pengguna')

@section('content')
<div class="d-flex gap-2 mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-archata">
        <i class="bi bi-pencil me-1"></i> Edit Pengguna
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-archata p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4"
                      style="width: 56px; height: 56px; background: var(--archata-green); color: var(--archata-gold);">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div>
                    <div class="fw-bold">{{ $user->name }}</div>
                    <small class="text-muted">{{ $user->email }}</small>
                </div>
            </div>
            <dl class="row small mb-0">
                <dt class="col-5">Peran</dt><dd class="col-7">{{ ucfirst($user->role) }}</dd>
                <dt class="col-5">Saldo poin</dt><dd class="col-7">{{ number_format($user->poin ?? 0, 0, ',', '.') }} poin</dd>
                <dt class="col-5">Reservasi</dt><dd class="col-7">{{ $user->bookings->count() }}</dd>
                <dt class="col-5">Terdaftar</dt><dd class="col-7">{{ $user->created_at?->translatedFormat('d M Y') }}</dd>
                <dt class="col-5">Login Google</dt><dd class="col-7">{{ $user->google_id ? 'Ya' : 'Tidak' }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-archata p-4 mb-4">
            <h6 class="fw-bold mb-3">Riwayat Reservasi</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light"><tr><th>Kode</th><th>Kamar</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($user->bookings->sortByDesc('created_at') as $b)
                        <tr>
                            <td class="fw-semibold">{{ $b->kode_reservasi }}</td>
                            <td>{{ $b->room->nama ?? '-' }}</td>
                            <td><small>{{ $b->check_in->format('d M') }} - {{ $b->check_out->format('d M Y') }}</small></td>
                            <td>Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary">{{ $b->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-archata p-4">
            <h6 class="fw-bold mb-3">Riwayat Poin Reward</h6>
            @forelse($user->pointHistories as $h)
                <div class="d-flex justify-content-between border-bottom py-2 small">
                    <span>{{ $h->keterangan }} <span class="text-muted">&bull; {{ $h->created_at->translatedFormat('d M Y') }}</span></span>
                    <span class="fw-bold {{ $h->tipe === 'masuk' ? 'text-success' : 'text-danger' }}">
                        {{ $h->tipe === 'masuk' ? '+' : '-' }}{{ number_format($h->poin, 0, ',', '.') }}
                    </span>
                </div>
            @empty
                <div class="text-muted small">Belum ada riwayat poin.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
