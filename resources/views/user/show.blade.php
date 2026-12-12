@extends('layouts.user')

@section('title', $film->title)

@section('content')
    <div class="row">
        <div class="col-md-4">
            @if ($film->image)
                <img src="{{ asset('storage/' . $film->image) }}" class="img-fluid rounded" alt="{{ $film->title }}">
            @else
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                    style="height:400px;">No Poster</div>
            @endif
        </div>
        <div class="col-md-8">
            <h2>{{ $film->title }}</h2>
            <span class="badge bg-secondary mb-3">{{ $film->category->name }}</span>
            <p>{{ $film->description ?? 'Tidak ada deskripsi.' }}</p>
            <h4 class="text-primary">Rp {{ number_format($film->price, 0, ',', '.') }} <small class="text-muted fs-6">/
                    sewa</small></h4>
            <p>Stok tersedia: <strong>{{ $film->stock }}</strong></p>

            <form action="{{ route('cart.add', $film->id) }}" method="POST" class="d-flex gap-2 align-items-end">
                @csrf
                <div>
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="qty" value="1" min="1" max="{{ $film->stock }}"
                        class="form-control" style="width:100px;">
                </div>
                <button class="btn btn-success" {{ $film->stock < 1 ? 'disabled' : '' }}>
                    <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                </button>
            </form>

            <a href="{{ url('/') }}" class="btn btn-link mt-3 px-0">← Kembali ke katalog</a>
        </div>
    </div>
@stop
