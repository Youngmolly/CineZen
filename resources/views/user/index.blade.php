@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="mb-0">Katalog Film</h4>
            @auth
                <small class="text-muted">Halo, {{ Auth::user()->username }}</small>
            @endauth
        </div>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul..."
                value="{{ request('search') }}">
            <select name="category" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-primary">Cari</button>
        </form>
    </div>

    <div class="row g-3">
        @forelse ($films as $film)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-film h-100">
                    @if ($film->image)
                        <img src="{{ asset('storage/' . $film->image) }}" class="poster" alt="{{ $film->title }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center poster">No
                            Poster</div>
                    @endif
                    <div class="card-body p-3">
                        <h6 class="mb-1">{{ $film->title }}</h6>
                        <small class="text-muted d-block mb-2">{{ $film->category->name }}</small>
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold text-primary">Rp {{ number_format($film->price, 0, ',', '.') }}</span>
                            <small class="text-muted">Stok: {{ $film->stock }}</small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 pt-0 px-3 pb-3">
                        <a href="{{ route('film.detail', $film->slug) }}"
                            class="btn btn-sm btn-outline-primary w-100">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada film.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $films->links() }}
    </div>
@stop
