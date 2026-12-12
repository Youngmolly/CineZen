@extends('layouts.user')

@section('title', 'Keranjang')

@section('content')
    <h2 class="mb-4">Keranjang Sewa</h2>

    @if ($carts->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted">Keranjang masih kosong.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Lihat Katalog Film</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Poster</th>
                        <th>Judul</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($carts as $cart)
                        @php
                            $subtotal = $cart->film->price * $cart->qty;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                @if ($cart->film->image)
                                    <img src="{{ asset('storage/'.$cart->film->image) }}" width="60" alt="{{ $cart->film->title }}">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $cart->film->title }}</td>
                            <td>Rp {{ number_format($cart->film->price, 0, ',', '.') }}</td>
                            <td>{{ $cart->qty }}</td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('home') }}" class="btn btn-secondary">Lanjut Pilih Film</a>
            <a href="{{ route('checkout.index') }}" class="btn btn-success">Lanjut ke Checkout</a>
        </div>
    @endif
@stop