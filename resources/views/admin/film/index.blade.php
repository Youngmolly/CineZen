@extends('adminlte::page')

@section('css')
    <style>
        /* Menebalkan garis tabel */
        .table-bordered, 
        .table-bordered th, 
        .table-bordered td {
            border: 1px solid #adb5bd !important;
        }
        
        /* Header tabel jadi gelap dengan tulisan putih */
        .table thead th {
            border-bottom: 2px solid #6c757d !important;
            background-color: #343a40 !important; /* Warna abu-abu gelap */
            color: #ffffff !important; /* Tulisan putih */
        }
    </style>
@stop

@section('title', 'Daftar Film')

@section('content_header')
    <h1>Film</h1>
@stop

@section('content')
    <a href="{{ route('film.create') }}" class="btn btn-primary mb-3">Tambah Film</a>

    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari judul film..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($films as $i => $film)
            <tr>
                <td>{{ $films->firstItem() + $i }}</td>
                <td>
                    @if($film->image)
                        <img src="{{ asset('storage/'.$film->image) }}" width="60">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $film->title }}</td>
                <td>{{ $film->category->name }}</td>
                <td>Rp {{ number_format($film->price, 0, ',', '.') }}</td>
                <td>{{ $film->stock }}</td>
                <td>
                    <a href="{{ route('film.edit', $film->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('film.destroy', $film->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus film ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada film.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $films->links() }}
@stop