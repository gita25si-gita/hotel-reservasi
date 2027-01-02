@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="card-archata p-4" style="max-width: 720px;">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('partials.form-user', ['user' => $user, 'isSelf' => $isSelf])
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-archata">Perbarui Pengguna</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
