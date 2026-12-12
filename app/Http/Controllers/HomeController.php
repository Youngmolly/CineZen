<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua film beserta kategorinya
        $query = Film::with('category');

        // 2. Kalau user ngetik di kolom search, filter berdasarkan judul
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 3. Kalau user milih kategori, filter berdasarkan category_id
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // 4. Urutkan dari yang terbaru, lalu tampilkan 12 per halaman
        $films = $query->latest()->paginate(12);
        
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();

        return view('user.index', compact('films', 'categories'));
    }

    public function show(Film $film)
    {
        return view('user.show', compact('film'));
    }
}