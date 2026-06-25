@extends('layouts.app')
@section('title', 'My Profile')
@section('header_title', 'Pengaturan Akun')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h3 class="font-bold text-gray-800 text-xl tracking-tight">Pengaturan Profil</h3>
        <p class="text-sm text-gray-500">Kelola informasi pribadi dan keamanan akun Anda.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded shadow-sm flex items-center">
        <i class="fa fa-check-circle text-green-500 mr-3 text-lg"></i>
        <p class="text-green-700 font-bold text-sm">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded shadow-sm flex items-center">
        <i class="fa fa-exclamation-triangle text-red-500 mr-3 text-lg"></i>
        <p class="text-red-700 font-bold text-sm">{{ session('error') }}</p>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    
    {{-- KOTAK KIRI: INFO CARD (READ-ONLY) --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-1">
        <div class="bg-gray-800 h-24"></div>
        <div class="px-6 pb-6 text-center -mt-12">
            
            {{-- Avatar Placeholder (Inisial Nama) --}}
            <div class="w-24 h-24 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-3xl font-black mx-auto border-4 border-white shadow-md mb-4 uppercase">
                {{ substr($user->name, 0, 2) }}
            </div>
            
            <h4 class="font-black text-gray-800 text-xl">{{ $user->name }}</h4>
            <p class="text-sm text-gray-500 mb-4">{{ $user->email }}</p>

            {{-- Badge Role --}}
            <div class="inline-block px-4 py-1.5 bg-blue-50 text-blue-700 font-bold rounded-full text-xs uppercase tracking-widest border border-blue-100 mb-4">
                {{ $user->role }}
            </div>

            {{-- Info Spesifik Vendor --}}
            @if($user->role == 'vendor' && $user->vendor)
                <div class="mt-4 pt-4 border-t border-gray-100 text-left">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Instansi / Mitra</p>
                    <p class="text-sm font-bold text-gray-700 flex items-center"><i class="fa fa-building text-yellow-500 mr-2"></i> {{ $user->vendor->name }}</p>
                </div>
            @endif

            <div class="mt-6 p-4 bg-gray-50 rounded-xl text-left border border-gray-100">
                <p class="text-xs text-gray-500"><i class="fa fa-lock mr-1 text-gray-400"></i> Hak akses, email, dan data instansi dikelola oleh sistem pusat. Hubungi Developer/Admin jika terdapat kesalahan data.</p>
            </div>
        </div>
    </div>

    {{-- KOTAK KANAN: FORM UPDATE --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2">
        <h4 class="font-bold text-gray-800 text-lg mb-6 border-b border-gray-100 pb-3"><i class="fa fa-user-edit mr-2 text-blue-500"></i> Update Data Diri</h4>
        
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition">
                @error('name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="border-t border-gray-100 my-6 pt-6">
                <h4 class="font-bold text-gray-800 text-lg mb-4"><i class="fa fa-key mr-2 text-yellow-500"></i> Ganti Password</h4>
                <p class="text-xs text-gray-500 mb-6 bg-yellow-50 p-3 rounded border border-yellow-100">Biarkan kosong jika Anda tidak ingin mengubah password saat ini.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Password Lama --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" placeholder="Masukkan password lama..." class="w-full md:w-1/2 border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition">
                        @error('current_password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Password Baru</label>
                        <input type="password" name="new_password" placeholder="Minimal 6 karakter..." class="w-full border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition">
                        @error('new_password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Ulangi Password Baru</label>
                        <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru..." class="w-full border-gray-300 rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition">
                    </div>

                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection