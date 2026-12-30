<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#059669">
    <title>@yield('title', 'Dashboard') &mdash; UangQoe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            -webkit-tap-highlight-color: transparent;
        }
        @media (max-width: 639px) {
            input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
            select,
            textarea {
                font-size: 16px !important;
            }
        }
        .uq-bottom-nav {
            padding-bottom: env(safe-area-inset-bottom);
        }
        .uq-main-pad {
            padding-bottom: calc(6rem + env(safe-area-inset-bottom));
        }
        @media (min-width: 1024px) {
            .uq-main-pad {
                padding-bottom: 2rem;
            }
        }
    </style>
</head>
@php
    $userInitial = strtoupper(mb_substr(auth()->user()->name ?: 'U', 0, 1));
@endphp
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased overflow-x-hidden">
    <div class="min-h-screen lg:flex">
        <!-- Backdrop Sidebar Mobile -->
        <div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden" onclick="toggleSidebar(false)"></div>

        <!-- Sidebar (Desktop Static / Mobile Drawer) -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] lg:w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 lg:static lg:inset-auto shadow-2xl lg:shadow-none">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-600 text-white font-bold text-sm shadow-sm">UQ</span>
                    <div class="leading-tight">
                        <div class="font-bold text-slate-900 tracking-tight">UangQoe</div>
                        <div class="text-xs text-slate-500">Keuangan Bulanan</div>
                    </div>
                </a>
                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 active:scale-95 transition" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 p-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25h4.5v-5.25h4.5v5.25h4.5V9.75"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                    </svg>
                    <span>Transaksi</span>
                </a>

                <a href="{{ route('budgets.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('budgets.*') ? 'bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>
                    </svg>
                    <span>Anggaran (%)</span>
                </a>

                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                    </svg>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('reports.pdf') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition text-slate-600 hover:bg-slate-100 hover:text-slate-900 border border-transparent">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    <span>Unduh Laporan PDF</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <div class="px-3.5 mb-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Admin</div>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            <span>Panel Admin</span>
                        </a>
                    </div>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-100 bg-slate-50/60">
                <div class="flex items-center gap-3 mb-3 min-w-0">
                    <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold text-sm flex items-center justify-center shrink-0">
                        {{ $userInitial }}
                    </span>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-500 truncate">&#64;{{ auth()->user()->username }} &bull; {{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700 text-slate-600 text-sm font-medium py-2.5 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Header Sticky Mobile -->
            <header class="h-14 bg-white/95 backdrop-blur border-b border-slate-200 px-3.5 flex items-center justify-between gap-2 lg:hidden sticky top-0 z-20">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-600 text-white font-bold text-xs shrink-0 shadow-sm">UQ</span>
                    <div class="min-w-0 leading-tight">
                        <div class="text-sm font-bold text-slate-900 truncate">UangQoe</div>
                        <div class="text-[11px] text-slate-500 truncate">@yield('title', 'Dashboard')</div>
                    </div>
                </a>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('transactions.create') }}" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-semibold shadow-sm transition">
                        + Catat
                    </a>
                    <button type="button" onclick="toggleSidebar(true)" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 active:scale-95 transition" aria-label="Buka menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                </div>
            </header>

            <main class="uq-main-pad flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div data-flash-alert class="mb-4 flex items-start justify-between gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-lg leading-none px-1" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-flash-alert class="mb-4 flex items-start justify-between gap-3 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-sm">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                            </svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-lg leading-none px-1" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div data-flash-alert class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                            <button type="button" onclick="this.closest('[data-flash-alert]').remove()" class="text-rose-600 hover:text-rose-900 text-lg leading-none px-1" aria-label="Tutup">&times;</button>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bottom Navigation Bar Khusus Mobile -->
    <nav class="uq-bottom-nav fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t border-slate-200 lg:hidden shadow-lg" aria-label="Navigasi Mobile">
        <div class="h-16 max-w-lg mx-auto px-2 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex-1 min-w-0 flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'text-emerald-600 font-semibold' : 'text-slate-500 hover:text-slate-800' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25h4.5v-5.25h4.5v5.25h4.5V9.75"/>
                </svg>
                <span class="text-[11px] leading-tight truncate">Home</span>
            </a>

            <a href="{{ route('transactions.index') }}" class="flex-1 min-w-0 flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl transition {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.edit') || request()->routeIs('transactions.show') ? 'text-emerald-600 font-semibold' : 'text-slate-500 hover:text-slate-800' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                </svg>
                <span class="text-[11px] leading-tight truncate">Transaksi</span>
            </a>

            <div class="flex-1 flex items-center justify-center">
                <a href="{{ route('transactions.create') }}" aria-label="Tambah transaksi baru" class="-mt-5 w-12 h-12 rounded-2xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white flex items-center justify-center shadow-lg border-4 border-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </a>
            </div>

            <a href="{{ route('budgets.index') }}" class="flex-1 min-w-0 flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl transition {{ request()->routeIs('budgets.*') ? 'text-emerald-600 font-semibold' : 'text-slate-500 hover:text-slate-800' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>
                </svg>
                <span class="text-[11px] leading-tight truncate">Anggaran</span>
            </a>

            <button type="button" onclick="toggleSidebar(true)" class="flex-1 min-w-0 flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-xl text-slate-500 hover:text-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
                <span class="text-[11px] leading-tight truncate">Menu</span>
            </button>
        </div>
    </nav>

    <script>
        function toggleSidebar(open) {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', Boolean(open));
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') toggleSidebar(false);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                document.body.classList.remove('overflow-hidden');
            }
        });

        // Auto Pemisah Titik Ribuan (Rupiah) — Kompatibel Safari lama & Chrome modern
        (function () {
            var RUPIAH_SELECTOR = 'input[data-rupiah], input[name="amount"], input[name="nominal"], input[name="saldo"], input[name="balance"], input[name="income"], input[name="expense"], input[name="monthly_income"], input[name="budget_amount"], input[name="limit_amount"], input[name="target_amount"]';

            function stripTrailingZeros(raw) {
                return String(raw === null || raw === undefined ? '' : raw)
                    .trim()
                    .replace(/[.,]00$/, '');
            }

            function formatRupiahDigits(raw) {
                var digits = String(raw === null || raw === undefined ? '' : raw)
                    .replace(/\D/g, '')
                    .replace(/^0+(?=\d)/, '');
                if (!digits) return '';
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            window.formatRupiah = function (val) {
                return formatRupiahDigits(stripTrailingZeros(val));
            };

            window.parseRupiah = function (val) {
                return stripTrailingZeros(val).replace(/\D/g, '');
            };

            function isRupiahInput(el) {
                if (!el || el.tagName !== 'INPUT') return false;
                if (el.type === 'hidden' || el.hasAttribute('data-no-rupiah')) return false;
                return el.matches ? el.matches(RUPIAH_SELECTOR) : false;
            }

            function initRupiahInputs(root) {
                var scope = root || document;
                var inputs = scope.querySelectorAll(RUPIAH_SELECTOR);
                for (var i = 0; i < inputs.length; i++) {
                    var input = inputs[i];
                    if (input.type === 'hidden' || input.hasAttribute('data-no-rupiah')) continue;
                    if (input.type === 'number') {
                        input.type = 'text';
                        input.setAttribute('inputmode', 'numeric');
                        input.setAttribute('autocomplete', 'off');
                        input.removeAttribute('step');
                    } else if (!input.getAttribute('inputmode')) {
                        input.setAttribute('inputmode', 'numeric');
                    }
                    if (input.value) {
                        input.value = formatRupiahDigits(stripTrailingZeros(input.value));
                    }
                }
            }

            document.addEventListener('input', function (e) {
                var el = e.target;
                if (!isRupiahInput(el)) return;

                var start = typeof el.selectionStart === 'number' ? el.selectionStart : el.value.length;
                var digitsBeforeCursor = el.value.slice(0, start).replace(/\D/g, '').length;
                var formatted = formatRupiahDigits(el.value);
                el.value = formatted;

                var newPos = 0;
                var seen = 0;
                while (newPos < formatted.length && seen < digitsBeforeCursor) {
                    if (/\d/.test(formatted.charAt(newPos))) seen++;
                    newPos++;
                }
                if (el.setSelectionRange) {
                    try { el.setSelectionRange(newPos, newPos); } catch (err) {}
                }
            });

            document.addEventListener('paste', function (e) {
                var el = e.target;
                if (!isRupiahInput(el)) return;
                if (!e.clipboardData || !e.clipboardData.getData) return;
                var text = e.clipboardData.getData('text');
                if (!text) return;
                e.preventDefault();
                el.value = formatRupiahDigits(stripTrailingZeros(text));
            });

            document.addEventListener('submit', function (e) {
                if (e.defaultPrevented) return;
                var form = e.target;
                if (!form || !form.querySelectorAll) return;
                var inputs = form.querySelectorAll(RUPIAH_SELECTOR);
                for (var i = 0; i < inputs.length; i++) {
                    var input = inputs[i];
                    if (input.type === 'hidden' || input.hasAttribute('data-no-rupiah')) continue;
                    input.value = stripTrailingZeros(input.value).replace(/\D/g, '');
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                initRupiahInputs(document);
            });

            window.addEventListener('pageshow', function () {
                initRupiahInputs(document);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>