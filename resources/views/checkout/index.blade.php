@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
    <h2 class="mb-4">Konfirmasi Checkout</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">Item yang Disewa</div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Film</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carts as $cart)
                            <tr>
                                <td>{{ $cart->film->title }}</td>
                                <td>Rp {{ number_format($cart->film->price, 0, ',', '.') }}</td>
                                <td>{{ $cart->qty }}</td>
                                <td>Rp {{ number_format($cart->film->price * $cart->qty, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Pembayaran</h5>
                    <h3 class="text-primary fw-bold mb-4">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 btn-lg">Bayar Sekarang</button>
                    </form>
                    <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-2 text-muted">Batal</a>
                </div>
            </div>
        </div>
    </div>
@stop