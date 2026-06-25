@extends('layouts.app')
@section('title', 'Foreman Activity Monitor')
@section('header_title', 'Monitor Aktivitas Foreman')

@php
    use Carbon\Carbon;
@endphp

@section('content')

<style>
    .heatmap-cell {
        text-align: center;
        padding: 8px 4px;
        min-width: 35px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .heatmap-cell:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .heatmap-cell.empty {
        background-color: #f9fafb;
        color: #d1d5db;
    }

    .heatmap-cell.weekend {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.3);
    }

    .heatmap-cell.weekend.count-1 { background-color: rgba(239, 68, 68, 0.2); color: #7f1d1d; }
    .heatmap-cell.weekend.count-2 { background-color: rgba(239, 68, 68, 0.3); color: #7f1d1d; }
    .heatmap-cell.weekend.count-3 { background-color: rgba(239, 68, 68, 0.4); color: #7f1d1d; }
    .heatmap-cell.weekend.count-4 { background-color: rgba(239, 68, 68, 0.5); color: #7f1d1d; }
    .heatmap-cell.weekend.count-5 { background-color: rgba(239, 68, 68, 0.6); color: #7f1d1d; }
    .heatmap-cell.weekend.count-6-plus { background-color: rgba(239, 68, 68, 0.7); color: #7f1d1d; }

    .heatmap-cell.count-1 { background-color: #dbeafe; color: #0c4a6e; }
    .heatmap-cell.count-2 { background-color: #bfdbfe; color: #0c4a6e; }
    .heatmap-cell.count-3 { background-color: #7dd3fc; color: #164e63; }
    .heatmap-cell.count-4 { background-color: #38bdf8; color: #164e63; }
    .heatmap-cell.count-5 { background-color: #0ea5e9; color: white; }
    .heatmap-cell.count-6-plus { background-color: #0284c7; color: white; }

    .foreman-name {
        font-weight: 600;
        text-align: left;
        min-width: 150px;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        padding: 8px;
    }

    .date-header {
        font-weight: 600;
        background-color: #f3f4f6;
        color: #374151;
        text-align: center;
        font-size: 11px;
        padding: 6px 4px;
        border: 1px solid #e5e7eb;
        min-width: 35px;
    }

    .date-header.weekend {
        background-color: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
        color: #7f1d1d;
    }

    .date-header-empty {
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        min-width: 150px;
    }

    table {
        border-collapse: collapse;
        overflow-x: auto;
    }
</style>


{{-- 2. FILTER BULAN & TAHUN --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 p-4">
    <form method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1 uppercase tracking-wide">Bulan</label>
            <select name="month" class="border border-gray-300 rounded px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-600 mb-1 uppercase tracking-wide">Tahun</label>
            <select name="year" class="border border-gray-300 rounded px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none w-24">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-bold transition">
            <i class="fa fa-search mr-1"></i> Filter
        </button>

        <a href="{{ route('spv.foreman_activity') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded text-sm font-bold transition">
            <i class="fa fa-sync-alt mr-1"></i> Reset
        </a>
    </form>
</div>


{{-- 1. STATISTIK RINGKAS --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
        $totalAll = 0;
        $daysWithActivity = 0;
        foreach ($activityData as $data) {
            $totalAll += $data['data']->sum();
            $daysWithActivity += $data['data']->filter(fn($v) => $v > 0)->count();
        }
        $avgPerDay = $daysWithActivity > 0 ? round($totalAll / ($foremen->count() * $daysInMonth), 1) : 0;
    @endphp
    <div class="bg-blue-50 rounded-xl shadow-sm border border-blue-200 p-4">
        <p class="text-3xl font-bold text-blue-600">{{ $totalAll }}</p>
        <p class="text-xs text-gray-600 font-medium mt-1">Total Timesheet</p>
    </div>
    <div class="bg-green-50 rounded-xl shadow-sm border border-green-200 p-4">
        <p class="text-3xl font-bold text-green-600">{{ $foremen->count() }}</p>
        <p class="text-xs text-gray-600 font-medium mt-1">Jumlah Foreman</p>
    </div>
    <div class="bg-orange-50 rounded-xl shadow-sm border border-orange-200 p-4">
        <p class="text-3xl font-bold text-orange-600">{{ $avgPerDay }}</p>
        <p class="text-xs text-gray-600 font-medium mt-1">Avg/Hari/Foreman</p>
    </div>
    <div class="bg-purple-50 rounded-xl shadow-sm border border-purple-200 p-4">
        <p class="text-3xl font-bold text-purple-600">{{ $daysInMonth }}</p>
        <p class="text-xs text-gray-600 font-medium mt-1">Hari dalam Bulan</p>
    </div>
</div>

{{-- 2. LEGEND --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6 p-4">
    <p class="text-xs font-bold text-gray-600 mb-3 uppercase tracking-wide">Legenda Aktivitas</p>
    <div class="flex flex-wrap gap-6">
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded bg-gray-100 border border-gray-300"></div>
            <span class="text-xs text-gray-600">Tidak ada input</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded bg-blue-200"></div>
            <span class="text-xs text-gray-600">1 Timesheet</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded bg-blue-400"></div>
            <span class="text-xs text-gray-600">2-3 Timesheet</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded bg-blue-500"></div>
            <span class="text-xs text-gray-600">4-5 Timesheet</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded bg-blue-700"></div>
            <span class="text-xs text-gray-600">6+ Timesheet</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded" style="background-color: rgba(239, 68, 68, 0.3);"></div>
            <span class="text-xs text-gray-600">Weekend (Sabtu & Minggu)</span>
        </div>
    </div>
</div>

{{-- 3. TABEL HEATMAP --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
        <h3 class="text-lg font-bold text-white">
            <i class="fa fa-table mr-2"></i> Heatmap Aktivitas Foreman - {{ $monthName }}
        </h3>
    </div>

    <div class="overflow-x-auto p-4">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="date-header-empty">Foreman</th>
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $dateObj = Carbon::create($year, $month, $day);
                            $dayOfWeek = $dateObj->dayOfWeek; // 0 = Sunday, 6 = Saturday
                            $isWeekend = in_array($dayOfWeek, [0, 6]);
                        @endphp
                        <th class="date-header {{ $isWeekend ? 'weekend' : '' }}">{{ $day }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse($foremen as $foreman)
                    <tr>
                        <td class="foreman-name">{{ $foreman->name }}</td>
                        @php
                            $foremenActivityThisMonth = $activityData[$foreman->id]['data'] ?? collect();
                        @endphp
                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                                $count = $foremenActivityThisMonth[$dateStr] ?? 0;
                                $countClass = $count == 0 ? 'empty' : ($count >= 6 ? 'count-6-plus' : 'count-' . $count);
                                
                                $dateObj = Carbon::create($year, $month, $day);
                                $dayOfWeek = $dateObj->dayOfWeek;
                                $isWeekend = in_array($dayOfWeek, [0, 6]);
                                
                                $cellClass = $countClass;
                                if ($isWeekend) {
                                    $cellClass .= ' weekend';
                                }
                            @endphp
                            <td class="heatmap-cell {{ $cellClass }}" title="{{ $count }} timesheet pada tanggal {{ $day }}">
                                {{ $count > 0 ? $count : '-' }}
                            </td>
                        @endfor
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $daysInMonth + 1 }}" class="text-center py-8 text-gray-500">
                            <i class="fa fa-users text-3xl mb-2 block opacity-50"></i>
                            Belum ada data Foreman
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

