@extends('layouts.app')

@section('title', 'Daftar - SARANA')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card auth-shell">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="auth-form-panel">
                            <p class="text-primary text-uppercase small fw-bold mb-2">Bergabung dengan SARANA</p>
                            <h2 class="fw-bold mb-2">Buat akun baru</h2>
                            <p class="text-secondary mb-4">Isi data berikut untuk memulai.</p>

                            <form action="{{ route('register.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama lengkap</label>
                                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                                        class="form-control auth-input @error ('name') is-invalid @enderror"
                                        placeholder="Nama kamu" autocomplete="name" required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                                        class="form-control auth-input @error('email') is-invalid @enderror"
                                        placeholder="nama@email.com" autocomplete="email" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">Kata sandi</label>
                                    <input id="password" name="password" type="password"
                                        class="form-control auth-input @error('password') is-invalid @enderror"
                                        placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-semibold">Ulangi kata
                                        sandi</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-control auth-input" placeholder="Masukkan ulang kata sandi"
                                        autocomplete="new-password" required>
                                </div>

                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Buat akun</button>
                            </form>

                            <p class="text-secondary text-center mt-4 mb-0">
                                Sudah punya akun?
                                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
