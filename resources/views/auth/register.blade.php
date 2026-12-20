@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3">Buat akun pelanggan</h1>
                    <form method="post" action="{{ route('register.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama</label>
                            <input id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Nomor telepon</label>
                            <input id="phone" class="form-control @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="24">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Kata sandi</label>
                            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="new-password" aria-describedby="password-help" minlength="8" required>
                            <div id="password-help" class="form-text">Minimal 8 karakter, mengandung huruf dan angka. Contoh: Pangkonan123.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Konfirmasi kata sandi</label>
                            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                        </div>
                        <button class="btn btn-brand w-100">Daftar</button>
                    </form>
                    <p class="small text-secondary mt-3 mb-0">Akun yang dibuat dari halaman ini selalu berperan sebagai pelanggan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
