<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Monitoring') — POLIMDO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .nav-link { transition: all 0.2s; }
        .nav-link.active { background: #1E40AF; color: white !important; }
        .nav-link:hover { background: #DBEAFE; color: #1D4ED8 !important; }
        .nav-link.active:hover { background: #1E3A8A; }
    </style>
</head>
<body class="bg-slate-100 font-sans">

<div class="flex min-h-screen">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-64 bg-white shadow-lg flex flex-col fixed h-full z-30">

        {{-- Logo --}}
        <div class="bg-blue-800 px-5 py-5">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fa fa-chart-line text-white"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-sm leading-tight">Dashboard Monitoring</h1>
                    <p class="text-blue-300 text-xs">Aktivitas Mahasiswa</p>
                </div>
            </div>
        </div>

        {{-- User Info --}}
        <div class="px-4 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                <i class="fa fa-user text-blue-600 text-sm"></i>
            </div>
            <div class="overflow-hidden">
                <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full {{ Auth::user()->role === 'dosen' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} font-medium capitalize">
                    {{ Auth::user()->role }}
                </span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @if(Auth::user()->role === 'dosen')
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">Menu Dosen</p>
                <a href="{{ route('dosen.dashboard') }}"
                   class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : 'text-slate-600' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <i class="fa fa-home w-4 text-center"></i> Dashboard
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-users w-4 text-center"></i> Monitor Mahasiswa
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-bell w-4 text-center"></i> Notifikasi
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-file-alt w-4 text-center"></i> Laporan
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
            @else
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">Menu Mahasiswa</p>
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : 'text-slate-600' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium">
                    <i class="fa fa-home w-4 text-center"></i> Dashboard
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-clock w-4 text-center"></i> Aktivitas Saya
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-chart-bar w-4 text-center"></i> Rekap Kehadiran
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
                <a href="#"
                   class="nav-link text-slate-400 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium cursor-not-allowed">
                    <i class="fa fa-user w-4 text-center"></i> Profil
                    <span class="ml-auto text-xs bg-slate-100 text-slate-400 px-1.5 rounded">Soon</span>
                </a>
            @endif
        </nav>

        {{-- Logout --}}
        <div class="px-3 py-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition">
                    <i class="fa fa-sign-out-alt w-4 text-center"></i> Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1 ml-64 flex flex-col">

        {{-- Topbar --}}
        <header class="bg-white shadow-sm px-8 py-4 flex items-center justify-between sticky top-0 z-20">
            <div>
                <h2 class="text-base font-bold text-slate-800">@yield('page-title', 'Dashboard')</h2>
                <p class="text-xs text-slate-500 mt-0.5">@yield('page-subtitle', 'Selamat datang di sistem monitoring')</p>
            </div>
            <div class="flex items-center gap-3 text-sm text-slate-500">
                <i class="fa fa-calendar-alt text-slate-400"></i>
                {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-8 pt-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <div class="flex-1 px-8 pb-8">
            @yield('content')
        </div>

    </main>
</div>

@yield('scripts')
</body>
</html>
