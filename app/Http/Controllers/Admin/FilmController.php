<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::with('category');

        // Jika ada pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $films = $query->latest()->paginate(10);
        return view('admin.film.index', compact('films'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.film.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('films', 'public');
        }

        Film::create($data);
        return redirect()->route('film.index')->with('success', 'Film ditambahkan');
    }

    public function edit(Film $film)
    {
        $categories = Category::all();
        return view('admin.film.edit', compact('film', 'categories'));
    }

    public function update(Request $request, Film $film)
    {
        $request->validate([
            'title'       => 'required',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($film->image) {
                Storage::disk('public')->delete($film->image);
            }
            $data['image'] = $request->file('image')->store('films', 'public');
        }

        $film->update($data);
        return redirect()->route('film.index')->with('success', 'Film diupdate');
    }

    public function destroy(Film $film)
    {
        if ($film->image) {
            Storage::disk('public')->delete($film->image);
        }
        $film->delete();
        return redirect()->route('film.index')->with('success', 'Film dihapus');
    }
}