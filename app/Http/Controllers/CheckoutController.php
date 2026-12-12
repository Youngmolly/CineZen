<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::with('film')->where('user_id', Auth::id())->get();
        
        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($carts as $cart) {
            $total = $total + ($cart->film->price * $cart->qty);
        }
        
        return view('checkout.index', compact('carts', 'total'));
    }

    public function store()
    {
        $carts = Cart::with('film')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        // Mulai Database Transaction
        DB::beginTransaction();

        try {
            // 1. Hitung total dan bikin nomor invoice
            $total = 0;
            $invoice = 'INV-' . date('Ymd') . '-' . rand(100, 999);

            // 2. Simpan data ke tabel sales 
            $sale = Sale::create([
                'user_id'    => Auth::id(),
                'invoice_no' => $invoice,
                'total'      => 0,
                'status'     => 'active',
            ]);

            // 3. Looping setiap barang di keranjang
            foreach ($carts as $cart) {
                $subtotal = $cart->film->price * $cart->qty;
                $total = $total + $subtotal;

                // Simpan detail barang yang dibeli
                SaleDetail::create([
                    'sale_id'  => $sale->id,
                    'film_id'  => $cart->film->id,
                    'qty'      => $cart->qty,
                    'price'    => $cart->film->price,
                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok film
                $film = $cart->film;
                $film->stock = $film->stock - $cart->qty;
                $film->save();
            }

            // 4. Update total akhir di tabel sales
            $sale->total = $total;
            $sale->save();

            // 5. Kosongkan keranjang user
            Cart::where('user_id', Auth::id())->delete();

            // Kalau semua sukses, simpan permanen
            DB::commit();

            return redirect()->route('home')->with('success', 'Checkout Berhasil! Invoice: ' . $invoice);

        } catch (\Exception $e) {
            // Kalau ada error, batalkan semua
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'Terjadi kesalahan.');
        }
    }
}