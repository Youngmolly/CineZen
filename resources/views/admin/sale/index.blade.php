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

@section('title', 'Penjualan')

@section('content_header')
    <h1>Daftar Penjualan</h1>
@stop

@section('content')
    <form method="GET" class="mb-3">
        <input type="text" name="search" placeholder="Cari invoice / nama user..." value="{{ request('search') }}">
        <button type="submit">Cari</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>User</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sales as $i => $sale)
            <tr>
                <td>{{ $sales->firstItem() + $i }}</td>
                <td>{{ $sale->invoice_no }}</td>
                <td>{{ $sale->user->name }}</td>
                <td>{{ $sale->created_at->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                <td>{{ $sale->status }}</td>
                <td>
                    <a href="{{ route('sale.show', $sale->id) }}" class="btn btn-sm btn-info">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $sales->links() }}
@stop