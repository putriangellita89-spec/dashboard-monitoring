@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard Saya')
@section('page-subtitle', 'Pantau aktivitas belajarmu di POLIMDO')

@section('content')

{{-- Greeting --}}
<div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-xl p-6 mb-8 flex items-center gap-5">
    <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
        <i class="fa fa-user-graduate text-white text-2xl"></i>
    </div>
    <div>
        <h2 class="text-white font-bold text-lg">Halo, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-blue-100 text-sm mt-0.5">Semangat belajar hari ini. Pantau aktivitasmu di sini.</p>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-600 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-bolt text-blue-600 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Total Aktivitas</p>
            <p class="text-3xl font-bold text-slate-800">—</p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 3</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-calendar-check text-green-600 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Aktivitas Bulan Ini</p>
            <p class="text-3xl font-bold text-slate-800">—</p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 3</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fa fa-fire text-purple-600 text-lg"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500">Streak Aktif</p>
            <p class="text-3xl font-bold text-slate-800">— <span class="text-base font-normal text-slate-400">hari</span></p>
            <p class="text-xs text-slate-400 mt-0.5">Tersedia mulai Minggu 3</p>
        </div>
    </div>

</div>

{{-- Chart & Riwayat Placeholder --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-700">Grafik Aktivitas Mingguan</h3>
            <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full font-medium">Coming Soon</span>
        </div>
        <div class="h-48 bg-slate-50 rounded-lg flex flex-col items-center justify-center text-slate-400 gap-2">
            <i class="fa fa-chart-bar text-3xl text-slate-300"></i>
            <p class="text-sm">Grafik aktif di Minggu 3</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-700">Riwayat Aktivitas Terakhir</h3>
            <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full font-medium">Coming Soon</span>
        </div>
        <div class="h-48 bg-slate-50 rounded-lg flex flex-col items-center justify-center text-slate-400 gap-2">
            <i class="fa fa-clock text-3xl text-slate-300"></i>
            <p class="text-sm">Riwayat aktif di Minggu 3</p>
        </div>
    </div>

</div>

{{-- Info Akun --}}
<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-semibold text-slate-700 mb-4">Informasi Akun</h3>
    <div class="grid grid-cols-2 gap-4">
        <div class="p-4 bg-slate-50 rounded-lg">
            <p class="text-xs text-slate-500 mb-1">Nama Lengkap</p>
            <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
        </div>
        <div class="p-4 bg-slate-50 rounded-lg">
            <p class="text-xs text-slate-500 mb-1">Email</p>
            <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->email }}</p>
        </div>
        <div class="p-4 bg-slate-50 rounded-lg">
            <p class="text-xs text-slate-500 mb-1">Role</p>
            <span class="text-sm font-semibold text-green-700 bg-green-100 px-2 py-0.5 rounded-full capitalize">{{ Auth::user()->role }}</span>
        </div>
        <div class="p-4 bg-slate-50 rounded-lg">
            <p class="text-xs text-slate-500 mb-1">Bergabung</p>
            <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->created_at->format('d M Y') }}</p>
        </div>
    </div>
</div>

@endsection
