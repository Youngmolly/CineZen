@extends('layouts.user')

@section('title', 'Riwayat Sewa')

@section('content')
    <h2 class="mb-4">Riwayat Sewa Film</h2>

    @if($sales->isEmpty())
        <div class="alert alert-info">Kamu belum pernah menyewa film.</div>
    @else
        @foreach($sales as $sale)
        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span>Invoice: <strong>{{ $sale->invoice_no }}</strong></span>
                <span class="badge bg-{{ $sale->status == 'active' ? 'success' : 'secondary' }}">
                    {{ $sale->status == 'active' ? 'Sedang Disewa' : 'Selesai' }}
                </span>
            </div>
            <div class="card-body">
                <p class="mb-2 text-muted">Tanggal: {{ $sale->created_at->format('d M Y H:i') }}</p>
                
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Film</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->details as $detail)
                        <tr>
                            <td>{{ $detail->film->title }}</td>
                            <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <h5 class="text-end mt-3">Total: <strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></h5>
            </div>
        </div>
        @endforeach
    @endif
@stop