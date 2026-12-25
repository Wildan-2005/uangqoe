<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UangQoe') — Kelola Keuangan Bulanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-600 text-white font-bold text-xl shadow-sm mb-3">
                UQ
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">UangQoe</h1>
            <p class="text-sm text-slate-500 mt-1">Atur pemasukan, pengeluaran, tabungan &amp; anggaran bulanan</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>