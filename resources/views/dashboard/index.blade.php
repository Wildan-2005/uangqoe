@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Ringkasan Keuangan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Periode: <strong class="text-slate-700">{{ $summary['month_label'] }}</strong></p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
                <select name="month" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach ($months as $num => $label)
                        <option value="{{ $num }}" @selected($summary['month'] === $num)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="number" name="year" value="{{ $summary['year'] }}" min="2000" max="2100" class="w-24 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 cursor-pointer">Tampilkan</button>
            </form>
            <a href="{{ route('reports.pdf', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
               class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2">Unduh PDF</a>
            <a href="{{ route('transactions.create') }}"
               class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2">+ Transaksi</a>
        </div>
    </div>

    @if (count($summary['alerts']) > 0)
        <div class="space-y-2.5 mb-6">
            @foreach ($summary['alerts'] as $alert)
                <div class="rounded-xl border px-4 py-3 text-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 {{ $alert['status'] === 'danger' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                    <div>
                        <span class="font-bold">{{ $alert['status'] === 'danger' ? 'Melebihi Batas (>100%):' : 'Peringatan (>=80%):' }}</span>
                        Kategori <strong>{{ $alert['category']->name }}</strong> telah terpakai
                        <strong>{{ number_format($alert['usage_pct'], 1, ',', '.') }}%</strong>
                        (Rp {{ number_format($alert['realized_amount'], 0, ',', '.') }} dari batas Rp {{ number_format($alert['limit_amount'], 0, ',', '.') }}).
                    </div>
                    <a href="{{ route('budgets.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}" class="text-xs font-semibold underline shrink-0">Cek Anggaran</a>
                </div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pemasukan</div>
            <div class="text-xl font-bold text-emerald-700 mt-1.5">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Bulan {{ $summary['month_label'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pengeluaran</div>
            <div class="text-xl font-bold text-rose-700 mt-1.5">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Bulan {{ $summary['month_label'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Sisa Kas Bulan Ini</div>
            <div class="text-xl font-bold {{ $summary['remaining_balance'] < 0 ? 'text-rose-700' : 'text-slate-900' }} mt-1.5">Rp {{ number_format($summary['remaining_balance'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">Tabungan bersih: Rp {{ number_format($summary['net_saving_month'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Saldo Tabungan Kumulatif</div>
            <div class="text-xl font-bold text-sky-700 mt-1.5">Rp {{ number_format($summary['cumulative_savings'], 0, ',', '.') }}</div>
            <div class="text-xs text-slate-400 mt-1">s.d. akhir {{ $summary['month_label'] }}</div>
        </div>
    </div>

    @php
        $allocExpense = max(0, (float) $summary['total_expense']);
        $allocSaving = max(0, (float) $summary['net_saving_month']);
        $allocRemaining = max(0, (float) $summary['remaining_balance']);
        $hasAllocationData = ($allocExpense + $allocSaving + $allocRemaining) > 0;
        $hasExpenseCategoryData = count($summary['expense_by_category']) > 0;
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-3">
                <h2 class="font-semibold text-slate-900">Alokasi Keuangan Bulan Ini</h2>
                <p class="text-xs text-slate-400">Perbandingan Pengeluaran, Tabungan Bersih &amp; Sisa Kas</p>
            </div>
            @if ($hasAllocationData)
                <div class="relative h-64">
                    <canvas id="allocationChart"></canvas>
                </div>
            @else
                <div class="h-48 flex items-center justify-center text-sm text-slate-400">
                    Belum ada data pemasukan/pengeluaran untuk digambarkan.
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="mb-3">
                <h2 class="font-semibold text-slate-900">Pengeluaran per Kategori</h2>
                <p class="text-xs text-slate-400">Distribusi realisasi pengeluaran periode {{ $summary['month_label'] }}</p>
            </div>
            @if ($hasExpenseCategoryData)
                <div class="relative h-64">
                    <canvas id="expenseCategoryChart"></canvas>
                </div>
            @else
                <div class="h-48 flex items-center justify-center text-sm text-slate-400">
                    Belum ada transaksi pengeluaran pada periode ini.
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-slate-900">Progres Anggaran Bulan Ini</h2>
                <a href="{{ route('budgets.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}" class="text-xs font-medium text-emerald-600 hover:underline">Kelola &rarr;</a>
            </div>
            @if (count($summary['budget_items']) === 0)
                <p class="text-sm text-slate-500 py-4">Belum ada porsi anggaran diatur untuk periode ini.</p>
            @else
                <div class="space-y-3.5">
                    @foreach (array_slice($summary['budget_items'], 0, 5) as $item)
                        @php
                            $barWidth = min(100, max(0, $item['usage_pct']));
                            $barColor = match($item['status']) { 'danger' => 'bg-rose-500', 'warning' => 'bg-amber-400', 'no_income' => 'bg-slate-300', default => 'bg-emerald-500' };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-medium text-slate-700">{{ $item['category']->name }} ({{ number_format($item['percentage'], 1, ',', '.') }}%)</span>
                                <span class="font-semibold text-slate-600">{{ $item['status'] === 'no_income' ? 'Belum ada pemasukan' : number_format($item['usage_pct'], 1, ',', '.').'%' }}</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-slate-900">Transaksi Terbaru</h2>
                <a href="{{ route('transactions.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}" class="text-xs font-medium text-emerald-600 hover:underline">Lihat semua &rarr;</a>
            </div>
            @if ($recentTransactions->isEmpty())
                <p class="text-sm text-slate-500 py-4">Belum ada transaksi tercatat di bulan {{ $summary['month_label'] }}.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentTransactions as $tx)
                        @php
                            $amountClass = match($tx->type) { 'pemasukan' => 'text-emerald-700', 'tabungan' => $tx->saving_direction === 'tarik' ? 'text-amber-700' : 'text-sky-700', default => 'text-rose-700' };
                            $prefix = $tx->type === 'pemasukan' ? '+' : ($tx->type === 'pengeluaran' ? '-' : ($tx->saving_direction === 'tarik' ? '+' : ''));
                        @endphp
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-slate-800 truncate">
                                    {{ $tx->category?->name ?? 'Tanpa Kategori' }}
                                    @if ($tx->type === 'tabungan')<span class="text-xs font-normal text-sky-700">({{ ucfirst($tx->saving_direction ?? 'setor') }})</span>@endif
                                </div>
                                <div class="text-xs text-slate-400 truncate">{{ $tx->transaction_date?->format('d/m/Y') }}@if ($tx->description) &bull; {{ $tx->description }}@endif</div>
                            </div>
                            <div class="text-sm font-semibold whitespace-nowrap {{ $amountClass }}">{{ $prefix }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</div>
                        </div>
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

        const formatRp = (val) => 'Rp ' + Math.round(Number(val) || 0).toLocaleString('id-ID');
        const tooltipConfig = {
            callbacks: {
                label: function (ctx) {
                    const total = ctx.dataset.data.reduce((a, b) => a + Number(b || 0), 0);
                    const value = Number(ctx.raw || 0);
                    const pct = total > 0 ? ((value / total) * 100).toFixed(1).replace('.', ',') : '0,0';
                    return ' ' + ctx.label + ': ' + formatRp(value) + ' (' + pct + '%)';
                }
            }
        };

        const allocCanvas = document.getElementById('allocationChart');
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

        const catCanvas = document.getElementById('expenseCategoryChart');
        if (catCanvas) {
            const catItems = @json($summary['expense_by_category']);
            new window.Chart(catCanvas, {
                type: 'doughnut',
                data: {
                    labels: catItems.map(i => i.name),
                    datasets: [{
                        data: catItems.map(i => Number(i.total)),
                        backgroundColor: catItems.map(i => i.color || '#64748b'),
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