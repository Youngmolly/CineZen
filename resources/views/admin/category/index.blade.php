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

@section('title', 'Daftar Kategori')

@section('content_header')
    <h1>Kategori Film</h1>
@stop

@section('content')
    <a href="{{ route('category.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>

    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari kategori..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Slug</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $i => $category)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    <a href="{{ route('category.edit', $category->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categories->links() }}
@stop