@extends('layouts.admin')

@section('title', 'Kelola Kamar')
@section('page-title', 'Kelola Tipe Kamar')

@section('content')
<div class="card-archata p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Daftar Kamar Hotel Archata</h5>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-archata">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Kamar</th>
                    <th>Harga / Malam</th>
                    <th>Kapasitas</th>
                    <th>Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td class="fw-semibold">{{ $room->nama }}</td>
                    <td>Rp {{ number_format($room->harga, 0, ',', '.') }}</td>
                    <td>{{ $room->kapasitas ?? '-' }} Tamu</td>
                    <td>{{ $room->stok ?? '-' }} Unit</td>
                    <td class="text-end">
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data kamar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $rooms->links() }}
    </div>
</div>
@endsection