@extends('layouts.app')

@section('title', 'Anggaran')

@php
    $unallocatedPct = max(0, 100 - $summary['total_budget_pct']);
    $isOverAllocated = $summary['total_budget_pct'] > 100;
    $allocatedBarWidth = min(100, max(0, (float) $summary['total_budget_pct']));
@endphp

@section('content')
    <!-- Header & Filter Periode -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Pengaturan Anggaran (%)</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Porsi dihitung dari total pemasukan <strong class="text-slate-700">{{ $summary['month_label'] }}</strong>.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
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
            <form method="POST" action="{{ route('budgets.copy-previous') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $summary['month'] }}">
                <input type="hidden" name="year" value="{{ $summary['year'] }}">
                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 active:scale-95 text-slate-700 text-xs sm:text-sm font-medium px-3.5 py-2.5 transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/>
                    </svg>
                    <span>Salin Bulan Lalu</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Ringkasan Alokasi (2+1 di Mobile, 3 Kolom di Desktop) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 mb-4">
        <div class="col-span-2 sm:col-span-1 bg-white border border-emerald-200/80 rounded-2xl p-4 shadow-sm">
            <div class="text-[11px] sm:text-xs font-semibold text-emerald-700 uppercase tracking-wide">Dasar Pemasukan</div>
            <div class="text-lg sm:text-xl font-bold text-emerald-700 tabular-nums mt-1">
                Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white border {{ $isOverAllocated ? 'border-rose-200' : 'border-slate-200' }} rounded-2xl p-4 shadow-sm">
            <div class="text-[11px] sm:text-xs font-semibold text-slate-600 uppercase tracking-wide">Dialokasikan</div>
            <div class="text-lg sm:text-xl font-bold {{ $isOverAllocated ? 'text-rose-700' : 'text-slate-900' }} tabular-nums mt-1">
                {{ number_format($summary['total_budget_pct'], 2, ',', '.') }}%
            </div>
        </div>
        <div class="bg-white border {{ $isOverAllocated ? 'border-rose-200' : 'border-sky-200/80' }} rounded-2xl p-4 shadow-sm">
            <div class="text-[11px] sm:text-xs font-semibold {{ $isOverAllocated ? 'text-rose-700' : 'text-sky-700' }} uppercase tracking-wide">Sisa Porsi</div>
            <div class="text-lg sm:text-xl font-bold {{ $isOverAllocated ? 'text-rose-700' : 'text-sky-700' }} tabular-nums mt-1">
                {{ number_format($unallocatedPct, 2, ',', '.') }}%
            </div>
        </div>
    </div>

    <!-- Bar Visual Total Alokasi 100% -->
    <div class="bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-sm mb-4 sm:mb-5">
        <div class="flex items-center justify-between text-xs mb-1.5">
            <span class="font-medium text-slate-600">Komposisi Alokasi dari 100%</span>
            <span class="font-bold tabular-nums {{ $isOverAllocated ? 'text-rose-700' : 'text-slate-800' }}">
                {{ number_format($summary['total_budget_pct'], 1, ',', '.') }}% / 100%
            </span>
        </div>
        <div class="h-2.5 w-full bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-300 {{ $isOverAllocated ? 'bg-rose-500' : ($summary['total_budget_pct'] == 100 ? 'bg-emerald-500' : 'bg-sky-500') }}"
                style="width: {{ $allocatedBarWidth }}%"></div>
        </div>
    </div>

    <!-- Peringatan -->
    @if ($isOverAllocated)
        <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-800 flex items-start gap-2.5">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            <div><strong>Perhatian:</strong> Total alokasi porsi mencapai <strong>{{ number_format($summary['total_budget_pct'], 2, ',', '.') }}%</strong> (melebihi 100% dari pemasukan).</div>
        </div>
    @endif

    @if ($summary['total_income'] <= 0)
        <div class="mb-4 rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs sm:text-sm text-amber-800 flex items-start gap-2.5">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
            </svg>
            <div><strong>Belum ada pemasukan di bulan {{ $summary['month_label'] }}.</strong> Catat pemasukan terlebih dahulu agar porsi persentase terhitung menjadi batas Rupiah.</div>
        </div>
    @endif

    @foreach ($summary['alerts'] as $alert)
        @php $isDanger = $alert['status'] === 'danger'; @endphp
        <div class="mb-3 rounded-2xl px-4 py-3 text-xs sm:text-sm border flex items-start gap-2.5 {{ $isDanger ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
            <svg class="w-5 h-5 shrink-0 mt-0.5 {{ $isDanger ? 'text-rose-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <div>
                <strong>{{ $isDanger ? 'Melebihi Batas (>100%):' : 'Waspada (≥80%):' }}</strong>
                {{ $alert['category']->name }} terpakai <strong>{{ number_format($alert['usage_pct'], 1, ',', '.') }}%</strong>
                (Rp {{ number_format($alert['realized_amount'], 0, ',', '.') }} / Rp {{ number_format($alert['limit_amount'], 0, ',', '.') }}).
            </div>
        </div>
    @endforeach

    <!-- Form Atur / Perbarui Porsi -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm mb-5 sm:mb-6 transition-shadow" id="budget-form-card">
        <h2 class="text-sm sm:text-base font-semibold text-slate-900 mb-3">Atur / Perbarui Porsi Kategori</h2>
        <form method="POST" action="{{ route('budgets.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" name="month" value="{{ $summary['month'] }}">
            <input type="hidden" name="year" value="{{ $summary['year'] }}">

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="budget_category_id" class="block text-xs font-medium text-slate-600 mb-1.5">Kategori (Pengeluaran / Tabungan)</label>
                    <select id="budget_category_id" name="category_id" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                        @if ($expenseCategories->isNotEmpty())
                            <optgroup label="Pengeluaran">
                                @foreach ($expenseCategories as $cat)
                                    <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if ($savingCategories->isNotEmpty())
                            <optgroup label="Tabungan">
                                @foreach ($savingCategories as $cat)
                                    <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>

                <div class="grid grid-cols-2 sm:col-span-5 gap-3">
                    <div>
                        <label for="budget_percentage" class="block text-xs font-medium text-slate-600 mb-1.5">Porsi (%)</label>
                        <div class="relative">
                            <input type="number" id="budget_percentage" name="percentage" data-no-rupiah inputmode="decimal"
                                value="{{ old('percentage') }}" step="0.01" min="0.01" max="100" required
                                placeholder="mis. 20" oninput="updateEstimate()"
                                class="w-full rounded-xl border border-slate-300 pl-3.5 pr-8 py-2.5 text-sm font-semibold tabular-nums focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <span class="pointer-events-none absolute inset-y-0 right-0 pr-3 flex items-center text-xs font-bold text-slate-400">%</span>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500 mb-1.5">Estimasi Batas</div>
                        <div id="budget-estimate"
                            class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 text-sm font-bold text-slate-700 tabular-nums truncate">
                            Rp 0
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit"
                        class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-sm font-semibold py-2.5 shadow-sm transition cursor-pointer">
                        Simpan
                    </button>
                </div>
            </div>

            <!-- Preset Persentase Cepat -->
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] font-medium text-slate-400 mr-1">Cepat:</span>
                @foreach ([5, 10, 15, 20, 30, 50] as $presetPct)
                    <button type="button" data-pct-preset="{{ $presetPct }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 transition cursor-pointer">
                        {{ $presetPct }}%
                    </button>
                @endforeach
            </div>
        </form>

        @if ($expenseCategories->isEmpty() && $savingCategories->isEmpty())
            <p class="text-xs text-amber-700 mt-3">
                Belum ada kategori pengeluaran atau tabungan. Tambahkan dulu di menu
                <a href="{{ route('categories.index') }}" class="underline font-semibold">Kategori</a>.
            </p>
        @endif
    </div>

    <!-- Daftar Porsi Anggaran -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @if (count($summary['budget_items']) === 0)
            <div class="p-8 sm:p-10 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-700">Belum ada porsi anggaran pada {{ $summary['month_label'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Atur porsi kategori di formulir atas atau salin dari bulan lalu.</p>
            </div>
        @else
            <!-- Tampilan Kartu Khusus Mobile -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach ($summary['budget_items'] as $item)
                    @php
                        $barWidth = min(100, max(0, $item['usage_pct']));
                        $barColor = match($item['status']) {
                            'danger' => 'bg-rose-500',
                            'warning' => 'bg-amber-400',
                            'no_income' => 'bg-slate-300',
                            default => 'bg-emerald-500',
                        };
                        $badgeClass = match($item['status']) {
                            'danger' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'no_income' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        };
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-center shrink-0">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $item['category']->color }}"></span>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 truncate">{{ $item['category']->name }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ ucfirst($item['category']->type) }} &bull; <strong class="text-slate-700">{{ number_format($item['percentage'], 2, ',', '.') }}%</strong>
                                    </div>
                                </div>
                            </div>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border shrink-0 {{ $badgeClass }}">
                                {{ $item['status_label'] }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                            <div>
                                <div class="text-[11px] text-slate-500">Batas Anggaran</div>
                                <div class="font-bold text-slate-800 tabular-nums mt-0.5">Rp {{ number_format($item['limit_amount'], 0, ',', '.') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[11px] text-slate-500">Realisasi</div>
                                <div class="font-bold text-slate-900 tabular-nums mt-0.5">Rp {{ number_format($item['realized_amount'], 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                                <span class="font-semibold tabular-nums">{{ $item['status'] === 'no_income' ? '-' : number_format($item['usage_pct'], 1, ',', '.').'%' }}</span>
                                <span class="tabular-nums text-[11px]">Sisa: <strong class="text-slate-800">Rp {{ number_format($item['remaining_amount'], 0, ',', '.') }}</strong></span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $barColor }} rounded-full transition-all duration-300" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-0.5">
                            <button type="button" onclick="prefillBudget({{ $item['category']->id }}, {{ $item['percentage'] }})"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 text-xs font-semibold text-slate-700 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                </svg>
                                <span>Ubah</span>
                            </button>
                            <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" data-name="{{ $item['category']->name }}"
                                onsubmit="return confirm('Hapus porsi anggaran untuk ' + this.dataset.name + '?')">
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
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-right">Porsi</th>
                            <th class="px-4 py-3 text-right">Batas (Rp)</th>
                            <th class="px-4 py-3 text-right">Realisasi (Rp)</th>
                            <th class="px-4 py-3 w-48">Pemakaian</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($summary['budget_items'] as $item)
                            @php
                                $barWidth = min(100, max(0, $item['usage_pct']));
                                $barColor = match($item['status']) {
                                    'danger' => 'bg-rose-500',
                                    'warning' => 'bg-amber-400',
                                    'no_income' => 'bg-slate-300',
                                    default => 'bg-emerald-500',
                                };
                                $badgeClass = match($item['status']) {
                                    'danger' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'no_income' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2 font-medium text-slate-800">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $item['category']->color }}"></span>
                                        <span>{{ $item['category']->name }}</span>
                                    </div>
                                    <div class="text-xs text-slate-400 pl-4">{{ ucfirst($item['category']->type) }}</div>
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-slate-700 whitespace-nowrap tabular-nums">{{ number_format($item['percentage'], 2, ',', '.') }}%</td>
                                <td class="px-4 py-3 text-right text-slate-700 whitespace-nowrap tabular-nums">Rp {{ number_format($item['limit_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900 whitespace-nowrap tabular-nums">Rp {{ number_format($item['realized_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                                        <span class="tabular-nums">{{ $item['status'] === 'no_income' ? '-' : number_format($item['usage_pct'], 1, ',', '.').'%' }}</span>
                                        <span class="tabular-nums">Sisa: Rp {{ number_format($item['remaining_amount'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $barWidth }}%"></div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeClass }}">{{ $item['status_label'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="prefillBudget({{ $item['category']->id }}, {{ $item['percentage'] }})"
                                            class="text-xs font-semibold text-slate-600 hover:text-emerald-700 px-2.5 py-1.5 rounded-lg border border-transparent hover:border-emerald-200 hover:bg-emerald-50 transition cursor-pointer">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" data-name="{{ $item['category']->name }}"
                                            onsubmit="return confirm('Hapus porsi anggaran untuk ' + this.dataset.name + '?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold text-rose-600 hover:text-rose-800 px-2.5 py-1.5 rounded-lg border border-transparent hover:border-rose-200 hover:bg-rose-50 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    var totalIncome = @json((float) $summary['total_income']);

    function updateEstimate() {
        var input = document.getElementById('budget_percentage');
        var est = document.getElementById('budget-estimate');
        if (!input || !est) return;
        var pct = parseFloat(String(input.value || '').replace(',', '.')) || 0;
        est.textContent = 'Rp ' + Math.round(totalIncome * (pct / 100)).toLocaleString('id-ID');
    }

    function prefillBudget(categoryId, percentage) {
        var catSelect = document.getElementById('budget_category_id');
        var pctInput = document.getElementById('budget_percentage');
        var card = document.getElementById('budget-form-card');
        if (catSelect) catSelect.value = String(categoryId);
        if (pctInput) pctInput.value = percentage;
        updateEstimate();
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.classList.add('ring-2', 'ring-emerald-500/40');
            setTimeout(function () {
                card.classList.remove('ring-2', 'ring-emerald-500/40');
            }, 1400);
        }
        if (pctInput) {
            setTimeout(function () { pctInput.focus(); }, 250);
        }
    }

    document.querySelectorAll('[data-pct-preset]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var pctInput = document.getElementById('budget_percentage');
            if (!pctInput) return;
            pctInput.value = btn.getAttribute('data-pct-preset');
            updateEstimate();
            pctInput.focus();
        });
    });

    updateEstimate();
</script>
@endpush