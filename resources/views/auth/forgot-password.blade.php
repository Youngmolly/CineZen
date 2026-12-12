@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('header', 'Lupa Password?')

@section('content')
    <div class="text-center">
        <p class="mb-4">
            Jika Anda lupa password akun CineZen, silakan hubungi Admin kami untuk melakukan reset password.
        </p>
        
        <div class="alert alert-info">
            <i class="bi bi-envelope"></i> <strong>CineZenSupport@gmail.com</strong>
        </div>

        <p class="text-muted small">
            *Sertakan username dan email yang terdaftar saat menghubungi admin.
        </p>

        <a href="{{ route('login') }}" class="btn btn-primary w-100 mt-3">Kembali ke Halaman Login</a>
    </div>
@stop