@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="card-archata p-4" style="max-width: 720px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        @include('partials.form-user', ['user' => null, 'isSelf' => false])
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-archata">Simpan Pengguna</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
