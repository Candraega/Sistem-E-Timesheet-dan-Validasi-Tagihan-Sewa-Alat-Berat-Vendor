<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('vendor')->orderBy('name', 'asc')->get();
        $vendors = Vendor::orderBy('name', 'asc')->get();
        
        return view('developer.users.index', compact('users', 'vendors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:developer,manager,spv,foreman,vendor',
            'vendor_id' => [
                Rule::requiredIf($request->role === 'vendor'),
                'nullable',
                'exists:vendors,id',
            ],
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        
        // Logic Khusus Vendor
        $user->vendor_id = ($request->role === 'vendor') ? $request->vendor_id : null;
        
        $user->save();

        return redirect()->route('developer.users.index')->with('success', 'Akun berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|in:developer,manager,spv,foreman,vendor',
            'vendor_id' => [
                Rule::requiredIf($request->role === 'vendor'),
                'nullable',
                'exists:vendors,id',
            ],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->vendor_id = ($request->role === 'vendor') ? $request->vendor_id : null;

        // Cek kalau password diisi (artinya mau ganti password)
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('developer.users.index')->with('success', 'Akun berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) { 
            return redirect()->route('developer.users.index')->with('error', 'Tidak bisa menghapus akun Anda sendiri!');
        }

        $user->delete();
        return redirect()->route('developer.users.index')->with('success', 'Akun berhasil dihapus!');
    }
}
