@extends('layouts.app')

@section('title', 'Masuk & Daftar Akun')

@push('styles')
<style>
    .auth-divider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #6c757d;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(20, 50, 43, 0.18);
    }

    .auth-divider span {
        padding: 0 0.75rem;
    }

    .btn-google-archata {
        background-color: #fff;
        border: 1px solid rgba(20, 50, 43, 0.25);
        border-radius: 4px;
        color: var(--hijau, #14322b);
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: all 0.2s ease;
    }

    .btn-google-archata:hover,
    .btn-google-archata:focus {
        background-color: var(--krem, #f6f1e7);
        border-color: var(--emas, #c9a45c);
        color: var(--hijau-gelap, #0e2520);
        box-shadow: 0 2px 8px rgba(20, 50, 43, 0.12);
    }
</style>
@endpush

@section('content')

{{-- ===== Header halaman ===== --}}
<div class="container-fluid page-header mb-5 p-0" style="background-image: url('{{ asset('assets/img/carousel-1.jpg') }}');">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown" id="header-auth-title">Login</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center text-uppercase">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page" id="breadcrumb-auth-title">Login</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

{{-- ===== Form Login & Register ===== --}}
<div class="container-xxl py-5 pb-5">
    <div class="container pb-5">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title text-center text-primary text-uppercase">— AKUN ARCHATA —</h6>
            <h1 class="mb-5" style="font-family: serif; font-weight: normal;" id="auth-heading">Selamat datang kembali</h1>
        </div>

        {{-- Pesan Status / Sukses --}}
        @if(session('status') || session('sukses'))
            <div class="alert alert-success text-center mb-4">{{ session('status') ?? session('sukses') }}</div>
        @endif

        {{-- Pesan Error Validasi --}}
        @if($errors->any())
            <div class="alert alert-danger text-center mb-4">
                <ul class="mb-0 list-unstyled">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                {{-- FORM LOGIN --}}
                <div id="box-login" style="{{ old('form_type') === 'register' ? 'display: none;' : '' }}">
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="login">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="email" class="form-label text-dark fw-medium small text-uppercase">Email</label>
                                <input type="email" class="form-control py-3" id="email" name="email" placeholder="nama@email.com" value="{{ old('form_type') !== 'register' ? old('email') : '' }}" required autofocus oninvalid="this.setCustomValidity('Silakan isi alamat email Anda')" oninput="this.setCustomValidity('')">
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label text-dark fw-medium small text-uppercase">Kata sandi</label>
                                <div class="input-group">
                                    <input type="password" class="form-control py-3 border-end-0" id="password" name="password" placeholder="Masukkan kata sandi" required oninvalid="this.setCustomValidity('Silakan isi kata sandi Anda')" oninput="this.setCustomValidity('')">
                                    <button class="btn bg-white border border-start-0 text-muted px-3" type="button" onclick="togglePassword('password', this)" title="Tampilkan / Sembunyikan Kata Sandi">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-between align-items-center mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label text-muted small" for="remember">
                                        Ingat Saya
                                    </label>
                                </div>
                                <a href="#" class="text-muted small text-decoration-none">Lupa kata sandi?</a>
                            </div>
                            <div class="col-12 mt-4">
                                <button class="btn w-100 py-3 text-white text-uppercase fw-bold shadow-sm" type="submit" style="background-color: #0f2a24; letter-spacing: 1px; border-radius: 4px;">Masuk</button>
                            </div>
                            <div class="col-12">
                                <div class="auth-divider my-2">
                                    <span>atau</span>
                                </div>
                                <a href="{{ route('auth.google') }}" class="btn btn-google-archata w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                    <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                                        <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                        <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                        <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                                        <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                                    </svg>
                                    <span>Masuk dengan Google</span>
                                </a>
                            </div>
                            <div class="col-12 text-center mt-3">
                                <p class="mb-0 text-muted small">
                                    Belum punya akun?
                                    <a href="javascript:void(0)" onclick="tampilkanForm('register')" class="text-dark fw-bold text-decoration-underline">Daftar</a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- FORM REGISTER --}}
                <div id="box-register" style="{{ old('form_type') === 'register' ? '' : 'display: none;' }}">
                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="register">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="reg_name" class="form-label text-dark fw-medium small text-uppercase">Nama Lengkap</label>
                                <input type="text" class="form-control py-3" id="reg_name" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required oninvalid="this.setCustomValidity('Silakan isi nama lengkap Anda')" oninput="this.setCustomValidity('')">
                            </div>
                            <div class="col-12">
                                <label for="reg_email" class="form-label text-dark fw-medium small text-uppercase">Email</label>
                                <input type="email" class="form-control py-3" id="reg_email" name="email" placeholder="nama@email.com" value="{{ old('form_type') === 'register' ? old('email') : '' }}" required oninvalid="this.setCustomValidity('Silakan isi alamat email Anda')" oninput="this.setCustomValidity('')">
                            </div>
                            <div class="col-12">
                                <label for="reg_password" class="form-label text-dark fw-medium small text-uppercase">Kata sandi (Min. 8 karakter)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control py-3 border-end-0" id="reg_password" name="password" placeholder="Buat kata sandi" required oninvalid="this.setCustomValidity('Silakan buat kata sandi minimal 8 karakter')" oninput="this.setCustomValidity('')">
                                    <button class="btn bg-white border border-start-0 text-muted px-3" type="button" onclick="togglePassword('reg_password', this)" title="Tampilkan / Sembunyikan Kata Sandi">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="reg_password_confirmation" class="form-label text-dark fw-medium small text-uppercase">Konfirmasi Kata sandi</label>
                                <div class="input-group">
                                    <input type="password" class="form-control py-3 border-end-0" id="reg_password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required oninvalid="this.setCustomValidity('Silakan ulangi kata sandi Anda')" oninput="this.setCustomValidity('')">
                                    <button class="btn bg-white border border-start-0 text-muted px-3" type="button" onclick="togglePassword('reg_password_confirmation', this)" title="Tampilkan / Sembunyikan Konfirmasi Kata Sandi">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-light border small text-muted mb-0">
                                    Daftar sekarang dan dapatkan bonus awal <strong>500 Poin Archata Reward</strong>.
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button class="btn w-100 py-3 text-white text-uppercase fw-bold shadow-sm" type="submit" style="background-color: #0f2a24; letter-spacing: 1px; border-radius: 4px;">Daftar Akun</button>
                            </div>
                            <div class="col-12">
                                <div class="auth-divider my-2">
                                    <span>atau</span>
                                </div>
                                <a href="{{ route('auth.google') }}" class="btn btn-google-archata w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                    <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                                        <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                        <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                        <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                                        <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                                    </svg>
                                    <span>Masuk dengan Google</span>
                                </a>
                            </div>
                            <div class="col-12 text-center mt-3">
                                <p class="mb-0 text-muted small">
                                    Sudah punya akun?
                                    <a href="javascript:void(0)" onclick="tampilkanForm('login')" class="text-dark fw-bold text-decoration-underline">Masuk</a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function tampilkanForm(mode) {
        const boxLogin = document.getElementById('box-login');
        const boxRegister = document.getElementById('box-register');
        const heading = document.getElementById('auth-heading');
        const headerTitle = document.getElementById('header-auth-title');
        const breadcrumbTitle = document.getElementById('breadcrumb-auth-title');

        if (mode === 'register') {
            boxLogin.style.display = 'none';
            boxRegister.style.display = 'block';
            heading.innerText = 'Buat akun baru Anda';
            headerTitle.innerText = 'Daftar Akun';
            breadcrumbTitle.innerText = 'Daftar';
        } else {
            boxRegister.style.display = 'none';
            boxLogin.style.display = 'block';
            heading.innerText = 'Selamat datang kembali';
            headerTitle.innerText = 'Login';
            breadcrumbTitle.innerText = 'Login';
        }
    }

    window.addEventListener('DOMContentLoaded', function () {
        @if(old('form_type') === 'register')
            tampilkanForm('register');
        @endif
    });
</script>

@endsection