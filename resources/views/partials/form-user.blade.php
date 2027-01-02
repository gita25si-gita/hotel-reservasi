{{-- Form pengguna, dipakai bersama halaman Tambah dan Edit.
     Variabel: $user (null saat tambah), $isSelf (true bila admin mengedit akunnya sendiri) --}}
@php $isSelf = $isSelf ?? false; @endphp

<div class="mb-3">
    <label class="form-label fw-semibold">Nama Lengkap</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Alamat Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Peran</label>
    <select name="role" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf)>
        @foreach (['admin' => 'Admin', 'resepsionis' => 'Resepsionis', 'tamu' => 'Tamu'] as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('role', $user->role ?? 'tamu') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @if ($isSelf)
        <small class="text-muted">Peran akun Anda sendiri tidak dapat diubah.</small>
    @endif
    @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ $user ? 'Kata Sandi Baru' : 'Kata Sandi' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password" {{ $user ? '' : 'required' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($user)<small class="text-muted">Kosongkan jika tidak ingin mengubah kata sandi.</small>@endif
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Ulangi Kata Sandi</label>
        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
    </div>
</div>
