@extends('layouts.auth')

@section('title', 'Login')
@section('header', 'Login CineZen')

@section('content')
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
        <p class="text-center mt-2">
    <a href="{{ route('password.request') }}">Lupa Password?</a>
</p>
    </form>
    <p class="text-center mt-3 mb-0">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </p>
@stop