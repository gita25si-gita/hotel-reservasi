@extends('layouts.admin')

@section('title', 'Edit Kamar')
@section('page-title', 'Edit Tipe Kamar')

@section('content')
<div class="card-archata p-4" style="max-width: 700px;">
    <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Tipe Kamar</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $room->nama) }}" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Harga / Malam (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $room->harga) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kapasitas (Tamu)</label>
                <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', $room->kapasitas) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', $room->stok) }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $room->deskripsi) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-archata">Perbarui Kamar</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection