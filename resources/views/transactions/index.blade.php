@extends('layouts.app')

@section('title', 'Transaksi')

@php
    $hasExtraFilter = $q !== '' || $type !== 'all';
    $typeTabs = [
        'all' => 'Semua',
        'pengeluaran' => 'Pengeluaran',
        'pemasukan' => 'Pemasukan',
        'tabungan' => 'Tabungan',
    ];
@endphp

@section('content')
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Daftar Transaksi</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Periode: <strong class="text-slate-700">{{ $summary['month_label'] }}</strong>
            </p>
        </div>
        <div class="grid grid-cols-2 sm:flex items-center gap-2">
            <a href="{{ route('reports.pdf', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 active:scale-95 text-slate-700 text-xs sm:text-sm font-medium px-3.5 py-2.5 transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('transactions.create') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs sm:text-sm font-semibold px-3.5 py-2.5 shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <span>Tambah</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan Periode (Compact 2+1 di Mobile, 3 Kolom di Desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 mb-4 sm:mb-5">
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-3.5 py-3 sm:px-4">
            <div class="text-[11px] sm:text-xs text-emerald-700 font-medium">Pemasukan</div>
            <div class="text-base sm:text-lg font-bold text-emerald-800 tabular-nums mt-0.5 truncate">
                Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-rose-50 border border-rose-200 rounded-2xl px-3.5 py-3 sm:px-4">
            <div class="text-[11px] sm:text-xs text-rose-700 font-medium">Pengeluaran</div>
            <div class="text-base sm:text-lg font-bold text-rose-800 tabular-nums mt-0.5 truncate">
                Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}
            </div>
        </div>
        <div class="col-span-2 lg:col-span-1 bg-sky-50 border border-sky-200 rounded-2xl px-3.5 py-3 sm:px-4 flex items-center justify-between lg:block gap-2">
            <div class="min-w-0">
                <div class="text-[11px] sm:text-xs text-sky-700 font-medium">Tabungan Bersih Bulan Ini</div>
                <div class="text-base sm:text-lg font-bold text-sky-800 tabular-nums mt-0.5 truncate">
                    Rp {{ number_format($summary['net_saving_month'], 0, ',', '.') }}
                </div>
            </div>
            <div class="text-right lg:text-left lg:mt-0.5 shrink-0">
                <span class="text-[11px] text-sky-600 font-medium block lg:inline">Saldo kumulatif</span>
                <span class="text-xs font-semibold text-sky-700 tabular-nums">Rp {{ number_format($summary['cumulative_savings'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Filter Cepat Jenis (1 Ketuk di Mobile) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 mb-3 -mx-1 px-1">
        @foreach ($typeTabs as $tabKey => $tabLabel)
            @php
                $isActiveTab = $type === $tabKey;
                $tabParams = array_filter([
                    'month' => $summary['month'],
                    'year' => $summary['year'],
                    'type' => $tabKey,
                    'q' => $q !== '' ? $q : null,
                ], fn ($v) => $v !== null);
            @endphp
            <a href="{{ route('transactions.index', $tabParams) }}"
                class="whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border transition shrink-0
                    {{ $isActiveTab
                        ? 'bg-slate-900 text-white border-slate-900 shadow-sm'
                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900' }}">
                {{ $tabLabel }}
            </a>
        @endforeach

        <button type="button" id="toggle-filter-btn"
            class="md:hidden ml-auto whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold border border-slate-300 bg-white text-slate-700 shrink-0 active:scale-95 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/>
            </svg>
            <span>Filter</span>
        </button>
    </div>

    <!-- Panel Filter Periode & Pencarian -->
    <div id="filter-panel" class="{{ $hasExtraFilter ? 'block' : 'hidden' }} md:block bg-white border border-slate-200 rounded-2xl p-4 shadow-sm mb-4 sm:mb-5">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-2 sm:grid-cols-12 gap-3 items-end">
            <div class="col-span-1 sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Bulan</label>
                <select name="month" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                    @foreach ($months as $num => $label)
                        <option value="{{ $num }}" @selected($summary['month'] === $num)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-1 sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Tahun</label>
                <input type="number" name="year" data-no-rupiah inputmode="numeric" value="{{ $summary['year'] }}" min="2000" max="2100" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="col-span-2 sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm">
                    <option value="all" @selected($type === 'all')>Semua</option>
                    <option value="pemasukan" @selected($type === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($type === 'pengeluaran')>Pengeluaran</option>
                    <option value="tabungan" @selected($type === 'tabungan')>Tabungan</option>
                </select>
            </div>
            <div class="col-span-2 sm:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Keterangan</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="contoh: makan siang, gaji..." class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>
            <div class="col-span-2 sm:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-slate-800 hover:bg-slate-900 active:scale-95 text-white text-sm font-medium py-2.5 transition cursor-pointer">
                    Terapkan
                </button>
                @if ($hasExtraFilter)
                    <a href="{{ route('transactions.index', ['month' => $summary['month'], 'year' => $summary['year']]) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-3 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Daftar Transaksi -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @if ($transactions->isEmpty())
            <div class="p-8 sm:p-10 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-700">Belum ada transaksi di periode {{ $summary['month_label'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Ubah filter pencarian atau catat transaksi baru sekarang.</p>
                <a href="{{ route('transactions.create') }}" class="inline-flex items-center gap-1.5 mt-4 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold transition">
                    + Catat Transaksi
                </a>
            </div>
        @else
            <!-- Tampilan Kartu Khusus Mobile -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach ($transactions as $tx)
                    @php
                        $isIncome = $tx->type === 'pemasukan';
                        $isSaving = $tx->type === 'tabungan';
                        $amountColor = $isIncome
                            ? 'text-emerald-700'
                            : ($isSaving ? ($tx->saving_direction === 'tarik' ? 'text-amber-700' : 'text-sky-700') : 'text-rose-700');
                        $amountPrefix = $isIncome ? '+' : ($isSaving && $tx->saving_direction === 'setor' ? '' : ($isSaving ? '' : '-'));
                        $badgeClass = $isIncome
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : ($isSaving ? 'bg-sky-50 text-sky-700 border-sky-200' : 'bg-rose-50 text-rose-700 border-rose-200');
                        $badgeLabel = $isIncome
                            ? 'Pemasukan'
                            : ($isSaving ? 'Tabungan (' . ucfirst($tx->saving_direction ?? 'setor') . ')' : 'Pengeluaran');
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/70 bg-slate-50">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $tx->category?->color ?? '#64748b' }}"></span>
                                </span>
                                <div class="min-w-0">
                                    <div class="font-semibold text-sm text-slate-900 truncate">
                                        {{ $tx->category?->name ?? 'Tanpa Kategori' }}
                                    </div>
                                    @if ($tx->description)
                                        <div class="text-xs text-slate-600 mt-0.5 leading-snug">{{ $tx->description }}</div>
                                    @endif
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                        <span class="text-[11px] text-slate-500 font-medium">{{ $tx->transaction_date?->format('d/m/Y') }}</span>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-sm tabular-nums whitespace-nowrap {{ $amountColor }}">
                                    {{ $amountPrefix }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('transactions.edit', $tx) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 text-xs font-semibold text-slate-700 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                </svg>
                                <span>Ubah</span>
                            </a>
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 active:scale-95 text-xs font-semibold text-rose-700 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Tabel Khusus Desktop/Tablet -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $tx)
                            @php
                                $amountColor = $tx->type === 'pemasukan'
                                    ? 'text-emerald-700'
                                    : ($tx->type === 'tabungan' ? ($tx->saving_direction === 'tarik' ? 'text-amber-700' : 'text-sky-700') : 'text-rose-700');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600 tabular-nums">{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate-800">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $tx->category?->color ?? '#64748b' }}"></span>
                                        {{ $tx->category?->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($tx->type === 'pemasukan')
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Pemasukan</span>
                                    @elseif ($tx->type === 'pengeluaran')
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">Pengeluaran</span>
                                    @else
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">Tabungan ({{ ucfirst($tx->saving_direction ?? 'setor') }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $tx->description ?: '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold whitespace-nowrap tabular-nums {{ $amountColor }}">Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('transactions.edit', $tx) }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-700 px-2.5 py-1.5 rounded-lg border border-transparent hover:border-emerald-200 hover:bg-emerald-50 transition">Ubah</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 px-2.5 py-1.5 rounded-lg border border-transparent hover:border-rose-200 hover:bg-rose-50 transition cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-100">{{ $transactions->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var btn = document.getElementById('toggle-filter-btn');
        var panel = document.getElementById('filter-panel');
        if (!btn || !panel) return;
        btn.addEventListener('click', function () {
            panel.classList.toggle('hidden');
        });
    })();
</script>
@endpush