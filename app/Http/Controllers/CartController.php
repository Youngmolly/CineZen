<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        // Ambil keranjang milik user yang login
        $carts = Cart::with('film')->where('user_id', Auth::id())->get();
        return view('cart.index', compact('carts'));
    }

    public function add(Request $request, Film $film)
    {
        $request->validate(['qty' => 'required|integer|min:1']);

        // 1. Cek apakah film ini sudah ada di keranjang user
        $cart = Cart::where('user_id', Auth::id())
                    ->where('film_id', $film->id)
                    ->first();

        // 2. Tentukan total qty baru
        if ($cart) {
            $qtyBaru = $cart->qty + $request->qty;
        } else {
            $qtyBaru = $request->qty;
        }

        // 3. Cek apakah stok cukup
        if ($qtyBaru > $film->stock) {
            return back()->with('error', 'Stok tidak cukup! Sisa stok: ' . $film->stock);
        }

        // 4. Simpan ke database 
        if ($cart) {
            $cart->qty = $qtyBaru;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'film_id' => $film->id,
                'qty'     => $request->qty
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Berhasil masuk keranjang');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Item dihapus');
    }
}