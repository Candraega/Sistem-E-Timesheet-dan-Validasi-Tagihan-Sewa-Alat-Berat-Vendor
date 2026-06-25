@extends('layouts.app')

@section('title', 'Rekan Foreman')
@section('header_title', 'Rekan Tim Foreman')

@section('content')
@php
    $bulanLabel = \Carbon\Carbon::create($tahunIni, $bulanIni)->translatedFormat('F Y');
@endphp

<div class="max-w-5xl mx-auto pb-10">

    {{-- HEADER --}}
    <div class="mb-6">
        <p class="text-sm text-gray-500">
            <i class="fa fa-users text-blue-500 mr-1"></i>
            Daftar seluruh rekan Foreman aktif — statistik timesheet bulan
            <span class="font-semibold text-gray-700">{{ \Carbon\Carbon::create($tahunIni, $bulanIni)->translatedFormat('F Y') }}</span>.
        </p>
    </div>

    {{-- SUMMARY CARD --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa fa-hard-hat"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Foreman</p>
                <p class="text-2xl font-extrabold text-gray-800">{{ $foremen->count() }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa fa-file-alt"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Timesheet Bulan Ini</p>
                <p class="text-2xl font-extrabold text-gray-800">{{ $foremen->sum('ts_bulan_ini') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa fa-check-circle"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Disetujui</p>
                <p class="text-2xl font-extrabold text-gray-800">{{ $foremen->sum('ts_approved') }}</p>
            </div>
        </div>
    </div>

    {{-- DAFTAR FOREMAN --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-bold text-gray-800 text-base">
                <i class="fa fa-id-badge text-blue-500 mr-2"></i> Daftar Rekan Foreman
            </h4>
            <span class="text-xs text-gray-400 font-medium">{{ \Carbon\Carbon::create($tahunIni, $bulanIni)->translatedFormat('F Y') }}</span>
        </div>

        @if($foremen->isEmpty())
            <div class="py-16 text-center text-gray-400">
                <i class="fa fa-users-slash text-4xl mb-3"></i>
                <p class="font-medium">Belum ada data foreman.</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($foremen as $foreman)
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between px-6 py-4 gap-4
                    {{ $foreman->is_me ? 'bg-blue-50/60' : 'hover:bg-slate-50' }} transition-colors">

                    {{-- IDENTITAS --}}
                    <div class="flex items-center gap-4 min-w-0">
                        {{-- Avatar Inisial --}}
                        <div class="w-11 h-11 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-base
                            {{ $foreman->is_me ? 'bg-blue-600' : 'bg-slate-400' }}">
                            {{ strtoupper(substr($foreman->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-bold text-gray-800 text-sm truncate">{{ $foreman->name }}</p>
                                @if($foreman->is_me)
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full uppercase">Kamu</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 truncate">{{ $foreman->email }}</p>
                        </div>
                    </div>

                    {{-- STATISTIK TIMESHEET --}}
                    <div class="flex items-center gap-3 flex-wrap sm:flex-nowrap">
                        <div class="text-center px-3 py-2 bg-slate-100 rounded-lg min-w-[64px]">
                            <p class="text-lg font-extrabold text-gray-800 leading-none">{{ $foreman->ts_bulan_ini }}</p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider mt-0.5">Total</p>
                        </div>
                        <div class="text-center px-3 py-2 bg-yellow-50 rounded-lg min-w-[64px]">
                            <p class="text-lg font-extrabold text-yellow-600 leading-none">{{ $foreman->ts_pending }}</p>
                            <p class="text-[10px] text-yellow-500 uppercase tracking-wider mt-0.5">Pending</p>
                        </div>
                        <div class="text-center px-3 py-2 bg-emerald-50 rounded-lg min-w-[64px]">
                            <p class="text-lg font-extrabold text-emerald-600 leading-none">{{ $foreman->ts_approved }}</p>
                            <p class="text-[10px] text-emerald-500 uppercase tracking-wider mt-0.5">Approved</p>
                        </div>
                        <div class="text-center px-3 py-2 bg-red-50 rounded-lg min-w-[64px]">
                            <p class="text-lg font-extrabold text-red-500 leading-none">{{ $foreman->ts_rejected }}</p>
                            <p class="text-[10px] text-red-400 uppercase tracking-wider mt-0.5">Ditolak</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
