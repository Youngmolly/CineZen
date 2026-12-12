<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('user');

        // Search berdasarkan invoice atau nama user (relasi)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('invoice_no', 'like', '%' . $search . '%')
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
        }

        $sales = $query->latest()->paginate(10);
        return view('admin.sale.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        // Muat relasi detail dan film
        $sale->load('details.film', 'user');
        return view('admin.sale.show', compact('sale'));
    }

    public function updateStatus(Sale $sale)
    {
        // Ubah status dari 'active' menjadi 'finished'
        $sale->status = 'finished';
        $sale->save();

        return back()->with('success', 'Transaksi berhasil diselesaikan!');
    }
}