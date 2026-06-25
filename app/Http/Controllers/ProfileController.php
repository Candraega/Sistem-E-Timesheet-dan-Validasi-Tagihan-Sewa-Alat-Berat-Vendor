<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {/** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed', 
        ]);

        // Cek kalau user mau ganti password
        if ($request->filled('new_password')) {
            // Verifikasi password lama dulu
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->with('error', 'Password saat ini salah! Coba lagi.');
            }
            // Ganti ke password baru
            $user->password = Hash::make($request->new_password);
        }

        // Update nama
        $user->name = $request->name;
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}