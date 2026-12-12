<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Jika yang login admin, tampilkan view admin. Jika user, tampilkan view user.
        if ($user->role == 'admin') {
            return view('admin.profile', compact('user'));
        } else {
            return view('user.profile', compact('user'));
        }
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'avatar' => 'nullable|image|max:2048', // Maksimal 2MB
            'password' => 'nullable|min:6|confirmed',
        ]);

        // 1. Update Nama & No HP
        $user->name = $request->name;
        $user->phone = $request->phone;

        // 2. Upload Foto Profil (Avatar) jika ada
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Simpan foto baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // 3. Ganti Password jika diisi
        if ($request->password != null) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}