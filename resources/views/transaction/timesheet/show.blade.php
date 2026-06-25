@extends('layouts.app')

@section('title', 'Detail Timesheet')
@section('header_title', 'Detail Laporan')

@section('content')
<div class="max-w-5xl mx-auto">
    <a href="{{ url()->previous() }}" class="inline-flex items-center text-gray-500 hover:text-blue-600 font-bold mb-4 transition">
        <i class="fa fa-arrow-left mr-2"></i> Kembali ke Dashboard
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @include('transaction.timesheet._modal_detail')
    </div>
</div>
@endsection