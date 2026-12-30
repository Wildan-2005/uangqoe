@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Header & Filter Periode -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Ringkasan Keuangan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Periode: <strong class="text-slate-700">{{ $summary['month_label'] }}</strong>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <select name="month" class="flex-1 sm:flex-none rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                    @foreach ($months as $num => $label)
                        <option value="{{ $num }}" @selected($summary['month'] === $num)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="number" name="year" data-no-rupiah inputmode="numeric" value="{{ $summary['year'] }}" min="2000" max="2100"
                    class="w-20 sm:w-24 rounded-xl border border-slate-300 bg-white px-2.5 py-2.5 text-sm text-center tabular-nums">
                <button type="submit"
                    class="rounded-xl bg-slate-800 hover:bg-slate-900 active:scale-95 text-white text-sm font-medium px-4 py-2.5 shrink-0 transition cursor-pointer">
                    Lihat
                </button>
            </form>

            <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <a href="{{ route('reports.pdf', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 active:scale-95 text-slate-700 text-xs sm:text-sm font-medium px-3.5 py-2.5 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    <span>Unduh PDF</span>
                </a>
                <a href="{{ route('transactions.create') }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Transaksi</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Peringatan Anggaran -->
    @if (count($summary['alerts']) > 0)
        <div class="space-y-2.5 mb-4 sm:mb-6">
            @foreach ($summary['alerts'] as $alert)
                @php $isDanger = $alert['status'] === 'danger'; @endphp
                <div class="rounded-2xl border px-4 py-3 text-xs sm:text-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 shadow-sm {{ $isDanger ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 {{ $isDanger ? 'text-rose-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        <div class="leading-snug">
                            <span class="font-bold">{{ $isDanger ? 'Melebihi Batas (>100%):' : 'Peringatan (≥80%):' }}</span>
                            Kategori <strong>{{ $alert['category']->name }}</strong> terpakai
                            <strong>{{ number_format($alert['usage_pct'], 1, ',', '.') }}%</strong>
                            (Rp {{ number_format($alert['realized_amount'], 0, ',', '.') }} / Rp {{ number_format($alert['limit_amount'], 0, ',', '.') }}).
                        </div>
                    </div>
                    <a href="{{ route('budgets.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                        class="inline-flex items-center justify-center rounded-xl border px-3 py-1.5 text-xs font-semibold shrink-0 transition {{ $isDanger ? 'border-rose-300 bg-white/80 hover:bg-white text-rose-700' : 'border-amber-300 bg-white/80 hover:bg-white text-amber-800' }}">
                        Cek Anggaran &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <!-- 4 Kartu KPI Utama (2x2 di HP, 4 Kolom di Desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5 sm:mb-6">
        <div class="bg-white border border-emerald-200/80 rounded-2xl p-3.5 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-emerald-700 uppercase tracking-wide">Pemasukan</span>
                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3"/>
                    </svg>
                </span>
            </div>
            <div class="text-[15px] sm:text-xl font-bold text-emerald-700 tabular-nums mt-2 leading-snug break-words">
                Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-400 mt-1 truncate">{{ $summary['month_label'] }}</div>
        </div>

        <div class="bg-white border border-rose-200/80 rounded-2xl p-3.5 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-rose-700 uppercase tracking-wide">Pengeluaran</span>
                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18"/>
                    </svg>
                </span>
            </div>
            <div class="text-[15px] sm:text-xl font-bold text-rose-700 tabular-nums mt-2 leading-snug break-words">
                Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-400 mt-1 truncate">{{ $summary['month_label'] }}</div>
        </div>

        <div class="bg-white border {{ $summary['remaining_balance'] < 0 ? 'border-rose-200' : 'border-slate-200' }} rounded-2xl p-3.5 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-slate-600 uppercase tracking-wide">Sisa Kas</span>
                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl {{ $summary['remaining_balance'] < 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"/>
                    </svg>
                </span>
            </div>
            <div class="text-[15px] sm:text-xl font-bold {{ $summary['remaining_balance'] < 0 ? 'text-rose-700' : 'text-slate-900' }} tabular-nums mt-2 leading-snug break-words">
                Rp {{ number_format($summary['remaining_balance'], 0, ',', '.') }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-400 mt-1 truncate">
                Tab. bersih: Rp {{ number_format($summary['net_saving_month'], 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white border border-sky-200/80 rounded-2xl p-3.5 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-semibold text-sky-700 uppercase tracking-wide">Tabungan</span>
                <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
            </div>
            <div class="text-[15px] sm:text-xl font-bold text-sky-700 tabular-nums mt-2 leading-snug break-words">
                Rp {{ number_format($summary['cumulative_savings'], 0, ',', '.') }}
            </div>
            <div class="text-[11px] sm:text-xs text-slate-400 mt-1 truncate">Saldo kumulatif</div>
        </div>
    </div>

    @php
        $allocExpense = max(0, (float) $summary['total_expense']);
        $allocSaving = max(0, (float) $summary['net_saving_month']);
        $allocRemaining = max(0, (float) $summary['remaining_balance']);
        $hasAllocationData = ($allocExpense + $allocSaving + $allocRemaining) > 0;
        $hasExpenseCategoryData = count($summary['expense_by_category']) > 0;
    @endphp

    <!-- Grafik Alokasi & Pengeluaran per Kategori -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-5 sm:mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
            <div class="mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Alokasi Keuangan Bulan Ini</h2>
                <p class="text-xs text-slate-400">Pengeluaran, Tabungan Bersih &amp; Sisa Kas</p>
            </div>
            @if ($hasAllocationData)
                <div class="relative h-60 sm:h-64">
                    <canvas id="allocationChart"></canvas>
                </div>
            @else
                <div class="h-44 sm:h-48 flex items-center justify-center text-center text-xs sm:text-sm text-slate-400 px-4">
                    Belum ada data pemasukan atau pengeluaran untuk digambarkan.
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
            <div class="mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Pengeluaran per Kategori</h2>
                <p class="text-xs text-slate-400">Distribusi realisasi periode {{ $summary['month_label'] }}</p>
            </div>
            @if ($hasExpenseCategoryData)
                <div class="relative h-60 sm:h-64">
                    <canvas id="expenseCategoryChart"></canvas>
                </div>
            @else
                <div class="h-44 sm:h-48 flex items-center justify-center text-center text-xs sm:text-sm text-slate-400 px-4">
                    Belum ada transaksi pengeluaran pada periode ini.
                </div>
            @endif
        </div>
    </div>

    <!-- Progres Anggaran & Transaksi Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Progres Anggaran Bulan Ini</h2>
                <a href="{{ route('budgets.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                    class="text-xs font-semibold text-emerald-600 hover:underline shrink-0">
                    Kelola &rarr;
                </a>
            </div>
            @if (count($summary['budget_items']) === 0)
                <div class="py-6 text-center">
                    <p class="text-xs sm:text-sm text-slate-500">Belum ada porsi anggaran diatur untuk periode ini.</p>
                    <a href="{{ route('budgets.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                        class="inline-flex items-center mt-3 px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Atur Anggaran (%)
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach (array_slice($summary['budget_items'], 0, 5) as $item)
                        @php
                            $barWidth = min(100, max(0, $item['usage_pct']));
                            $barColor = match($item['status']) {
                                'danger' => 'bg-rose-500',
                                'warning' => 'bg-amber-400',
                                'no_income' => 'bg-slate-300',
                                default => 'bg-emerald-500',
                            };
                            $pctTextColor = match($item['status']) {
                                'danger' => 'text-rose-700',
                                'warning' => 'text-amber-700',
                                'no_income' => 'text-slate-400',
                                default => 'text-emerald-700',
                            };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="flex items-center gap-2 font-medium text-slate-700 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $item['category']->color ?? '#64748b' }}"></span>
                                    <span class="truncate">{{ $item['category']->name }} <span class="text-slate-400 font-normal">({{ number_format($item['percentage'], 1, ',', '.') }}%)</span></span>
                                </span>
                                <span class="font-bold tabular-nums shrink-0 {{ $pctTextColor }}">
                                    {{ $item['status'] === 'no_income' ? 'Belum ada pemasukan' : number_format($item['usage_pct'], 1, ',', '.').'%' }}
                                </span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $barColor }} rounded-full transition-all duration-300" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Transaksi Terbaru</h2>
                <a href="{{ route('transactions.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                    class="text-xs font-semibold text-emerald-600 hover:underline shrink-0">
                    Lihat semua &rarr;
                </a>
            </div>
            @if ($recentTransactions->isEmpty())
                <div class="py-6 text-center">
                    <p class="text-xs sm:text-sm text-slate-500">Belum ada transaksi tercatat di bulan {{ $summary['month_label'] }}.</p>
                    <a href="{{ route('transactions.create') }}"
                        class="inline-flex items-center mt-3 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                        + Catat Transaksi
                    </a>
                </div>
            @else
                <div class="divide-y divide-slate-100 -mx-2">
                    @foreach ($recentTransactions as $tx)
                        @php
                            $amountClass = match($tx->type) {
                                'pemasukan' => 'text-emerald-700',
                                'tabungan' => $tx->saving_direction === 'tarik' ? 'text-amber-700' : 'text-sky-700',
                                default => 'text-rose-700',
                            };
                            $prefix = $tx->type === 'pemasukan' ? '+' : ($tx->type === 'pengeluaran' ? '-' : ($tx->saving_direction === 'tarik' ? '+' : ''));
                        @endphp
                        <a href="{{ route('transactions.edit', $tx) }}"
                            class="px-2 py-2.5 rounded-xl flex items-center justify-between gap-3 hover:bg-slate-50 active:bg-slate-100 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-center shrink-0">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $tx->category?->color ?? '#64748b' }}"></span>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $tx->category?->name ?? 'Tanpa Kategori' }}
                                        @if ($tx->type === 'tabungan')
                                            <span class="text-xs font-medium text-sky-700">({{ ucfirst($tx->saving_direction ?? 'setor') }})</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-400 truncate">
                                        {{ $tx->transaction_date?->format('d/m/Y') }}@if ($tx->description) &bull; {{ $tx->description }}@endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-sm font-bold tabular-nums whitespace-nowrap {{ $amountClass }}">
                                    {{ $prefix }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.Chart === 'undefined') return;

        var formatRp = function (val) {
            return 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
        };

        var tooltipConfig = {
            callbacks: {
                label: function (ctx) {
                    var total = ctx.dataset.data.reduce(function (a, b) { return a + Number(b || 0); }, 0);
                    var value = Number(ctx.raw || 0);
                    var pct = total > 0 ? ((value / total) * 100).toFixed(1).replace('.', ',') : '0,0';
                    return ' ' + ctx.label + ': ' + formatRp(value) + ' (' + pct + '%)';
                }
            }
        };

        var allocCanvas = document.getElementById('allocationChart');
        if (allocCanvas) {
            new window.Chart(allocCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Pengeluaran', 'Tabungan Bersih', 'Sisa Kas'],
                    datasets: [{
                        data: @json([$allocExpense, $allocSaving, $allocRemaining]),
                        backgroundColor: ['#f43f5e', '#0ea5e9', '#10b981'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14, font: { size: 12 } } },
                        tooltip: tooltipConfig
                    }
                }
            });
        }

        var catCanvas = document.getElementById('expenseCategoryChart');
        if (catCanvas) {
            var catItems = @json($summary['expense_by_category']);
            new window.Chart(catCanvas, {
                type: 'doughnut',
                data: {
                    labels: catItems.map(function (i) { return i.name; }),
                    datasets: [{
                        data: catItems.map(function (i) { return Number(i.total); }),
                        backgroundColor: catItems.map(function (i) { return i.color || '#64748b'; }),
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, font: { size: 12 } } },
                        tooltip: tooltipConfig
                    }
                }
            });
        }
    });
</script>
@endpush