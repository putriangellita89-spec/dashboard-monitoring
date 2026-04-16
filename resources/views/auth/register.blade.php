<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Dashboard Monitoring POLIMDO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-950 via-blue-800 to-blue-600 flex items-center justify-center px-4 py-8">

<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-blue-800 px-8 py-7 text-center">
            <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa fa-user-plus text-white text-xl"></i>
            </div>
            <h1 class="text-white font-bold text-lg">Buat Akun Baru</h1>
            <p class="text-blue-200 text-sm mt-1">Dashboard Monitoring POLIMDO</p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">

            @if($errors->any())
                <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa fa-exclamation-circle flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"><i class="fa fa-user"></i></span>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                            placeholder="Nama lengkap Anda"
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('name') border-red-400 @enderror">
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"><i class="fa fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            placeholder="email@polimdo.ac.id"
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('email') border-red-400 @enderror">
                    </div>
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Role</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"><i class="fa fa-id-badge"></i></span>
                        <select name="role"
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition bg-white appearance-none">
                            <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="dosen"     {{ old('role') == 'dosen'     ? 'selected' : '' }}>Dosen</option>
                        </select>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"><i class="fa fa-chevron-down"></i></span>
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"><i class="fa fa-lock"></i></span>
                        <input type="password" name="password" required
                            placeholder="Minimal 8 karakter"
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('password') border-red-400 @enderror">
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"><i class="fa fa-lock"></i></span>
                        <input type="password" name="password_confirmation" required
                            placeholder="Ulangi password"
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg text-sm transition flex items-center justify-center gap-2">
                    <i class="fa fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
    <p class="text-center text-blue-200/70 text-xs mt-5">Politeknik Negeri Manado &copy; 2026  •  Kelompok 5</p>
</div>
</body>
</html>
