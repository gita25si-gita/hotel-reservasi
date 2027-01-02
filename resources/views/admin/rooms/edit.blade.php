@extends('layouts.admin')

@section('title', 'Edit Kamar')
@section('page-title', 'Edit Tipe Kamar')

@section('content')
<div class="card-archata p-4" style="max-width: 700px;">
    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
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
                <label class="form-label">Kapasitas Tamu</label>
                <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas', $room->kapasitas) }}" placeholder="Contoh: 2 Dewasa, 1 Anak" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', $room->stok) }}" required>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Tempat Tidur</label>
                <input type="text" name="bed" class="form-control" value="{{ old('bed', $room->bed) }}" placeholder="1 King Bed">
            </div>
            <div class="col-md-4">
                <label class="form-label">Kamar Mandi</label>
                <input type="text" name="bath" class="form-control" value="{{ old('bath', $room->bath) }}" placeholder="1 Rain Shower">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ukuran</label>
                <input type="text" name="ukuran" class="form-control" value="{{ old('ukuran', $room->ukuran) }}" placeholder="36 m²">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto Utama Kamar</label>
            <input type="file" name="foto" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('foto') is-invalid @enderror" onchange="pratinjauFoto(this)">
            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2MB.</small>
            <div class="mt-2">
                <img id="pratinjau-foto" src="{{ $room->fotoUrl() }}" alt="Pratinjau foto"
                     class="rounded border" style="max-height: 180px; ">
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

<script>
    function pratinjauFoto(input) {
        const img = document.getElementById('pratinjau-foto');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }
</script>
@endsection
