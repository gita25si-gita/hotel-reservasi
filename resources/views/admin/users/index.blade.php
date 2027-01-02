@extends('layouts.admin')

@section('title', 'Pengguna')
@section('page-title', 'Pengelolaan Pengguna')

@section('content')
<div class="row g-3 mb-4">
    @foreach(['admin' => ['Admin', 'bi-shield-lock'], 'resepsionis' => ['Resepsionis', 'bi-headset'], 'tamu' => ['Tamu', 'bi-person-heart']] as $key => [$label, $icon])
    <div class="col-12 col-md-4">
        <div class="card-archata p-3 d-flex flex-row justify-content-between align-items-center">
            <div>
                <div class="text-muted small text-uppercase fw-semibold">{{ $label }}</div>
                <div class="fs-2 fw-bold" style="color: var(--archata-green);">{{ $rekap[$key] }}</div>
            </div>
            <span class="badge rounded-3 p-2" style="background-color: var(--archata-green); color: var(--archata-gold);">
                <i class="bi {{ $icon }} fs-4"></i>
            </span>
        </div>
    </div>
    @endforeach
</div>

<div class="card-archata p-4">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.users.create') }}" class="btn btn-archata">
            <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </a>
    </div>
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau email...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select" onchange="this.form.submit()">
                <option value="">Semua peran</option>
                @foreach(['admin', 'resepsionis', 'tamu'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-archata flex-fill" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Pengguna</th>
                    <th>Peran</th>
                    <th class="text-center">Reservasi</th>
                    <th class="text-end">Poin</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <small class="text-muted">{{ $user->email }}</small>
                    </td>
                    <td>
                        @if($user->id === auth()->id())
                            <span class="badge bg-dark">{{ ucfirst($user->role) }} (Anda)</span>
                        @else
                            <form action="{{ route('admin.users.updateRole', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <select name="role" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                                    @foreach(['admin', 'resepsionis', 'tamu'] as $r)
                                        <option value="{{ $r }}" @selected($user->role === $r)>{{ ucfirst($r) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </td>
                    <td class="text-center">{{ $user->bookings_count }}</td>
                    <td class="text-end">{{ number_format($user->poin ?? 0, 0, ',', '.') }}</td>
                    <td><small class="text-muted">{{ $user->created_at?->translatedFormat('d M Y') }}</small></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
