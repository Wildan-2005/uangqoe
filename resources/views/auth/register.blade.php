@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-5">
        <h2 class="text-lg font-bold tracking-tight text-slate-900">Buat Akun Baru</h2>
        <p class="text-sm text-slate-500 mt-0.5">Daftar untuk mulai mencatat pemasukan, pengeluaran, dan anggaran bulanan.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   maxlength="100"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Nama lengkap Anda"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   minlength="4"
                   maxlength="30"
                   required
                   autocomplete="username"
                   placeholder="contoh: budi_s"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            <p class="text-xs text-slate-400 mt-1">Minimal 4 karakter (huruf, angka, garis bawah _, atau strip -).</p>
            @error('username')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   minlength="6"
                   required
                   autocomplete="new-password"
                   placeholder="Minimal 6 karakter"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   minlength="6"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi password"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2.5 transition cursor-pointer">
            Daftar Sekarang
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">Masuk di sini</a>
    </p>
@endsection