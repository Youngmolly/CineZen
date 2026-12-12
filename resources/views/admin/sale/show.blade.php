@extends('adminlte::page')

@section('title', 'Detail Penjualan')

@section('content_header')
    <h1>Detail Transaksi: {{ $sale->invoice_no }}</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    
                    {{-- Informasi Transaksi --}}
                    <table class="table table-bordered mb-4">
                        <tr>
                            <th width="200">Invoice</th>
                            <td>{{ $sale->invoice_no }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pembeli</th>
                            <td>{{ $sale->user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Transaksi</th>
                            <td>{{ $sale->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ $sale->status == 'active' ? 'warning' : 'success' }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total Bayar</th>
                            <td><strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>

                    {{-- Daftar Film --}}
                    <h4 class="mb-3">Film yang Disewa:</h4>
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Judul Film</th>
                                <th width="150">Harga</th>
                                <th width="80">Qty</th>
                                <th width="150">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sale->details as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->film->title ?? 'Film Dihapus' }}</td>
                                    <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Tidak ada detail film.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Tombol Aksi --}}
                    <div class="mt-4 d-flex justify-content-between align-items-center">
                        <a href="{{ route('sale.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                        </a>

                        {{-- Tombol Tandai Selesai (Hanya muncul jika status active) --}}
                        @if($sale->status == 'active')
                            <form action="{{ route('sale.updateStatus', $sale->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('PUT')
                                <button type="submit" 
                                        class="btn btn-success" 
                                        onclick="return confirm('Apakah Anda yakin ingin menandai sewa ini sebagai selesai?')">
                                    <i class="fas fa-check-circle"></i> Tandai Selesai
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
@stop