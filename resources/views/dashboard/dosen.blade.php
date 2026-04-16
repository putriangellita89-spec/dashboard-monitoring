@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . Auth::user()->name . '!')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-600 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-users text-blue-600 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <p class="text-3xl font-bold text-slate-800">—</p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 3</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-circle-check text-green-600 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Aktif Hari Ini</p>
            <p class="text-3xl font-bold text-slate-800">—</p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 4</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500 flex items-center gap-4">
        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-triangle-exclamation text-red-500 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Perlu Perhatian</p>
            <p class="text-3xl font-bold text-slate-800">—</p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 4</p>
        </div>
    </div>

</div>

{{-- Chart Placeholder --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-700">Grafik Aktivitas Harian</h3>
            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-medium">Coming Soon</span>
        </div>
        <div class="h-48 bg-slate-50 rounded-lg flex flex-col items-center justify-center text-slate-400 gap-2">
            <i class="fa fa-chart-line text-3xl text-slate-300"></i>
            <p class="text-sm">Grafik akan aktif di Minggu 3</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-700">Monitor Mahasiswa Live</h3>
            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-medium">Coming Soon</span>
        </div>
        <div class="h-48 bg-slate-50 rounded-lg flex flex-col items-center justify-center text-slate-400 gap-2">
            <i class="fa fa-satellite-dish text-3xl text-slate-300"></i>
            <p class="text-sm">Live monitor aktif di Minggu 4</p>
        </div>
    </div>

</div>

@endsection
