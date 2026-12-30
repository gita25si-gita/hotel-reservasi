@extends('layouts.admin')

@section('title', 'Fasilitas Tambahan')
@section('page-title', 'Fasilitas Tambahan')

@section('content')
@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
<div class="row g-4">
    {{-- Form tambah --}}
    <div class="col-lg-4">
        <div class="card-archata p-4">
            <h5 class="fw-bold mb-3">Tambah Fasilitas</h5>
            <form action="{{ route('admin.addons.store') }}" method="POST">
                @csrf
                @include('admin.addons._form', ['addon' => null])
                <button type="submit" class="btn btn-archata w-100 mt-2">
                    <i class="bi bi-plus-lg me-1"></i> Simpan
                </button>
            </form>
            <small class="text-muted d-block mt-3">
                Fasilitas aktif akan menjadi pilihan tambahan saat tamu memesan kamar, misalnya sarapan pagi, extra bed, atau dekorasi kamar.
            </small>
        </div>
    </div>

    {{-- Daftar --}}
    <div class="col-lg-8">
        <div class="card-archata p-4">
            <h5 class="fw-bold mb-3">Daftar Fasilitas Tambahan</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fasilitas</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($addons as $addon)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $addon->nama }}</div>
                                <small class="text-muted">{{ $addon->deskripsi ?: '-' }}</small>
                            </td>
                            <td>
                                Rp {{ number_format($addon->harga, 0, ',', '.') }}
                                <small class="text-muted d-block">{{ $addon->satuan }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $addon->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $addon->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#edit-{{ $addon->id }}">Edit</button>
                                <form action="{{ route('admin.addons.toggle', $addon) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary">{{ $addon->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form action="{{ route('admin.addons.destroy', $addon) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada fasilitas tambahan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($addons as $addon)
<div class="modal fade" id="edit-{{ $addon->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('admin.addons.update', $addon) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit {{ $addon->nama }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('admin.addons._form', ['addon' => $addon])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-archata">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
