@extends('layouts.auth')

@section('title', 'Daftar')
@section('header', 'Daftar Akun CineZen')

@section('content')
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password (min 6 karakter)" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
        </div>
        <button class="btn btn-success w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </p>
@stop