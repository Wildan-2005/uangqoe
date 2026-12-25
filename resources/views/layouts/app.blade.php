<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') &mdash; UangQoe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden" onclick="toggleSidebar(false)"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-600 text-white font-bold text-sm">UQ</span>
                    <div class="leading-tight">
                        <div class="font-bold text-slate-900 tracking-tight">UangQoe</div>
                        <div class="text-xs text-slate-500">Keuangan Bulanan</div>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100" aria-label="Tutup menu">&times;</button>
            </div>

            <nav class="flex-1 p-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Transaksi</a>
                <a href="{{ route('budgets.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('budgets.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Anggaran (%)</a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('categories.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Kategori</a>
                <a href="{{ route('reports.pdf') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition text-slate-600 hover:bg-slate-100 hover:text-slate-900">Unduh Laporan PDF</a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <div class="px-3.5 mb-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Admin</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">Panel Admin</a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-100">
                <div class="mb-3 min-w-0">
                    <div class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-500 truncate">&#64;{{ auth()->user()->username }} &bull; {{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-slate-200 hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700 text-slate-600 text-sm font-medium py-2 transition cursor-pointer">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 bg-white border-b border-slate-200 px-4 flex items-center justify-between lg:hidden sticky top-0 z-20">
                <button type="button" onclick="toggleSidebar(true)" class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-sm font-medium text-slate-700">Menu</button>
                <span class="font-bold text-slate-900">UangQoe</span>
                <a href="{{ route('transactions.create') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold">+ Catat</a>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        function toggleSidebar(open) {
            document.getElementById('sidebar').classList.toggle('-translate-x-full', !open);
            document.getElementById('sidebar-backdrop').classList.toggle('hidden', !open);
        }
    </script>
    @stack('scripts')
</body>
</html>