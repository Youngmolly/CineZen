@extends('adminlte::page')

@section('title', 'Edit Film')

@section('content_header')
    <h1>Edit Film</h1>
@stop

@section('content')
    <form action="{{ route('film.update', $film->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Judul Film</label>
            <input type="text" name="title" class="form-control" value="{{ $film->title }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $film->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ $film->description }}</textarea>
        </div>
        <div class="form-group">
            <label>Harga Sewa</label>
            <input type="number" name="price" class="form-control" value="{{ $film->price }}" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="{{ $film->stock }}" required>
        </div>
        <div class="form-group">
            <label>Poster (biarkan kosong jika tidak diganti)</label>
            <input type="file" name="image" class="form-control">
            @if($film->image)
                <img src="{{ asset('storage/'.$film->image) }}" width="100" class="mt-2">
            @endif
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('film.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@stop