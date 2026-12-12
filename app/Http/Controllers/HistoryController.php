<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        // Ambil transaksi milik user yang sedang login
        $sales = Sale::where('user_id', Auth::id())->latest()->get();
        
        return view('user.history', compact('sales'));
    }
}