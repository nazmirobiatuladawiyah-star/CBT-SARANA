@extends('layouts.app')

@section('title', 'Masuk - SARANA')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card auth-shell">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="auth-form-panel">
                            <p class="text-primary text-uppercase small fw-bold mb-2">Akun SARANA</p>
                            <h2 class="fw-bold mb-2">Masuk ke akun</h2>
                            <p class="text-secondary mb-4">Gunakan email dan kata sandi yang terdaftar.</p>

                            <form action="{{ route('login.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                                        class="form-control auth-input @error('email') is-invalid @enderror"
                                        placeholder="nama@email.com" autocomplete="email" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">Kata sandi</label>
                                    <input id="password" name="password" type="password"
                                        class="form-control auth-input @error('password') is-invalid @enderror"
                                        placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- boolean --}}
                                <div class="form-check mb-4">
                                    <input id="remember" name="remember" type="checkbox" class="form-check-input"
                                        value="1" @checked(old('remember'))>
                                    <label for="remember" class="form-check-label text-secondary">Ingat saya</label>
                                </div>

                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Masuk</button>
                            </form>

                            <p class="text-secondary text-center mt-4 mb-0">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar
                                    sekarang</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
