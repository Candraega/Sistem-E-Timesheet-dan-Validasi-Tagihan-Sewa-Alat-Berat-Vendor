@extends('layouts.app')
@section('title', 'Team Structure')
@section('header_title', 'Struktur Tim')

@section('content')

{{-- 1. STATISTIK CEPAT --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Total Foreman</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_foremen'] }} <span class="text-xs font-normal text-gray-500">Orang</span></h3>
        <span class="text-xs text-blue-500 font-medium mt-2 flex items-center gap-1">
            <i class="fa-solid fa-users"></i> Tim Lapangan
        </span>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Total SPV</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_spvs'] }} <span class="text-xs font-normal text-gray-500">Orang</span></h3>
        <span class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
            <i class="fa-solid fa-user-tie"></i> Pengawas
        </span>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 transition hover:scale-[1.02]">
        <p class="text-xs text-gray-500 font-bold uppercase">Total Tim</p>
        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_team'] }} <span class="text-xs font-normal text-gray-500">Orang</span></h3>
        <span class="text-xs text-purple-500 font-medium mt-2 flex items-center gap-1">
            <i class="fa-solid fa-people-group"></i> Anggota Tim
        </span>
    </div>
</div>

{{-- 2. DAFTAR SPV --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h4 class="font-bold text-lg text-gray-800 flex items-center gap-2">
            <i class="fa-solid fa-user-tie text-green-600"></i>
            Daftar Supervisor (SPV)
        </h4>
        <p class="text-sm text-gray-500 mt-1">Pengawas lapangan yang bertanggung jawab atas foreman dan operasional harian.</p>
    </div>

    <div class="p-6">
        @if($spvs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($spvs as $spv)
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200 hover:shadow-md transition-all">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($spv->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h5 class="font-bold text-gray-800 truncate">{{ $spv->name }}</h5>
                                <p class="text-xs text-green-600 font-medium uppercase tracking-wider">Supervisor</p>
                                <div class="mt-2 space-y-1">
                                    <p class="text-xs text-gray-600 flex items-center gap-1">
                                        <i class="fa-solid fa-envelope text-gray-400"></i>
                                        {{ $spv->email ?? 'Email belum diisi' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fa-solid fa-users text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">Belum ada data Supervisor</p>
                <p class="text-sm text-gray-400">Tim supervisor akan muncul di sini setelah ditambahkan.</p>
            </div>
        @endif
    </div>
</div>

{{-- 3. DAFTAR FOREMAN --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h4 class="font-bold text-lg text-gray-800 flex items-center gap-2">
            <i class="fa-solid fa-hard-hat text-blue-600"></i>
            Daftar Foreman
        </h4>
        <p class="text-sm text-gray-500 mt-1">Foreman yang bertanggung jawab atas input timesheet dan koordinasi operator.</p>
    </div>

    <div class="p-6">
        @if($foremen->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($foremen as $foreman)
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200 hover:shadow-md transition-all">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($foreman->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h5 class="font-bold text-gray-800 truncate">{{ $foreman->name }}</h5>
                                <p class="text-xs text-blue-600 font-medium uppercase tracking-wider">Foreman</p>
                                <div class="mt-2 space-y-1">
                                    <p class="text-xs text-gray-600 flex items-center gap-1">
                                        <i class="fa-solid fa-envelope text-gray-400"></i>
                                        {{ $foreman->email ?? 'Email belum diisi' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fa-solid fa-hard-hat text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">Belum ada data Foreman</p>
                <p class="text-sm text-gray-400">Tim foreman akan muncul di sini setelah ditambahkan.</p>
            </div>
        @endif
    </div>
</div>

@endsection