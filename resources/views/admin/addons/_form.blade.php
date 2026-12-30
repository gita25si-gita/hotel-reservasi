<div class="mb-3">
    <label class="form-label fw-semibold">Nama Fasilitas</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $addon->nama ?? '') }}" placeholder="Contoh: Sarapan Pagi" required>
    @if(!$addon) @error('nama')<small class="text-danger">{{ $message }}</small>@enderror @endif
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>
    <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $addon->deskripsi ?? '') }}" placeholder="Keterangan singkat (opsional)">
</div>
<div class="row g-2">
    <div class="col-7">
        <label class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" name="harga" min="0" class="form-control" value="{{ old('harga', $addon->harga ?? 0) }}" required>
        @if(!$addon) @error('harga')<small class="text-danger">{{ $message }}</small>@enderror @endif
    </div>
    <div class="col-5">
        <label class="form-label fw-semibold">Satuan</label>
        <select name="satuan" class="form-select">
            @foreach(['per malam', 'sekali'] as $sat)
                <option value="{{ $sat }}" @selected(old('satuan', $addon->satuan ?? 'per malam') === $sat)>{{ ucfirst($sat) }}</option>
            @endforeach
        </select>
    </div>
</div>
