@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2 class="text-lg font-semibold text-slate-900 mb-5">Masuk ke Akun</h2>

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
                placeholder="contoh: budi_keuangan"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
            @error('username')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                placeholder="Masukkan password"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            Ingat saya di perangkat ini
        </label>

        <button
            type="submit"
            class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm py-2.5 transition cursor-pointer"
        >
            Masuk
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-emerald-600 hover:text-emerald-700">Daftar sekarang</a>
    </p>
@endsection