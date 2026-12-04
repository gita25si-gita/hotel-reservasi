@extends('layouts.admin')

@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Tipe Kamar Baru')

@section('content')
<div class="card-archata p-4" style="max-width: 700px;">
    <form action="{{ route('admin.rooms.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Tipe Kamar</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Harga / Malam (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kapasitas (Tamu)</label>
                <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', 2) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', 5) }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-archata">Simpan Kamar</button>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection