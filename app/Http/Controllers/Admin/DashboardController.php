<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Film;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Pendapatan pakai fungsi sum
        $totalPendapatan = Sale::sum('total');

        // Transaksi hari ini
        $hariIni = date('Y-m-d');
        $transaksiHariIni = Sale::whereDate('created_at', $hariIni)->count();

        // Ambil semua data SaleDetail, lalu jumlahkan qty
        $semuaDetail = SaleDetail::all();
        $filmDisewa = 0;
        foreach ($semuaDetail as $detail) {
            $filmDisewa = $filmDisewa + $detail->qty;
        }

        // Hitung user dengan role 'user'
        $totalUser = User::where('role', 'user')->count();

        return view('admin.dashboard', compact('totalPendapatan', 'transaksiHariIni', 'filmDisewa', 'totalUser'));
    }
}