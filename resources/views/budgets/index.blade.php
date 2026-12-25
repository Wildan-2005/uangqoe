@extends('layouts.app')

@section('title', 'Anggaran')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pengaturan Anggaran (%)</h1>
            <p class="text-sm text-slate-500 mt-0.5">Porsi dihitung dari total pemasukan <strong class="text-slate-700">{{ $summary['month_label'] }}</strong>.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
                <select name="month" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach ($months as $num => $label)<option value="{{ $num }}" @selected($summary['month'] === $num)>{{ $label }}</option>@endforeach
                </select>
                <input type="number" name="year" value="{{ $summary['year'] }}" min="2000" max="2100" class="w-24 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <button type="submit" class="rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 cursor-pointer">Tampilkan</button>
            </form>
            <form method="POST" action="{{ route('budgets.copy-previous') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $summary['month'] }}">
                <input type="hidden" name="year" value="{{ $summary['year'] }}">
                <button type="submit" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3.5 py-2 cursor-pointer">Salin Bulan Lalu</button>
            </form>
        </div>
    </div>

    @php
        $unallocatedPct = max(0, 100 - $summary['total_budget_pct']);
        $isOverAllocated = $summary['total_budget_pct'] > 100;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Dasar Total Pemasukan</div>
            <div class="text-xl font-bold text-emerald-700 mt-1">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Total Porsi Dialokasikan</div>
            <div class="text-xl font-bold {{ $isOverAllocated ? 'text-rose-700' : 'text-slate-900' }} mt-1">{{ number_format($summary['total_budget_pct'], 2, ',', '.') }}%</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
            <div class="text-xs font-medium text-slate-500">Sisa Belum Dialokasikan</div>
            <div class="text-xl font-bold {{ $isOverAllocated ? 'text-rose-700' : 'text-sky-700' }} mt-1">{{ number_format($unallocatedPct, 2, ',', '.') }}%</div>
        </div>
    </div>

    @if ($isOverAllocated)
        <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
            <strong>Perhatian:</strong> Total alokasi porsi mencapai <strong>{{ number_format($summary['total_budget_pct'], 2, ',', '.') }}%</strong> (melebihi 100% dari pemasukan).
        </div>
    @endif
    @if ($summary['total_income'] <= 0)
        <div class="mb-4 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
            <strong>Belum ada pemasukan di bulan {{ $summary['month_label'] }}.</strong> Catat pemasukan terlebih dahulu agar porsi persentase terhitung menjadi batas Rupiah.
        </div>
    @endif
    @foreach ($summary['alerts'] as $alert)
        <div class="mb-3 rounded-xl px-4 py-3 text-sm border {{ $alert['status'] === 'danger' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
            <strong>{{ $alert['status'] === 'danger' ? 'Melebihi Batas (>100%):' : 'Waspada (>=80%):' }}</strong>
            {{ $alert['category']->name }} terpakai <strong>{{ number_format($alert['usage_pct'], 1, ',', '.') }}%</strong>
            (Rp {{ number_format($alert['realized_amount'], 0, ',', '.') }} / Rp {{ number_format($alert['limit_amount'], 0, ',', '.') }}).
        </div>
    @endforeach

    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm mb-6 mt-4" id="budget-form-card">
        <h2 class="text-sm font-semibold text-slate-900 mb-3">Atur / Perbarui Porsi Kategori</h2>
        <form method="POST" action="{{ route('budgets.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @csrf
            <input type="hidden" name="month" value="{{ $summary['month'] }}">
            <input type="hidden" name="year" value="{{ $summary['year'] }}">
            <div class="sm:col-span-5">
                <label for="budget_category_id" class="block text-xs font-medium text-slate-600 mb-1">Kategori (Pengeluaran / Tabungan)</label>
                <select id="budget_category_id" name="category_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @if ($expenseCategories->isNotEmpty())
                        <optgroup label="Pengeluaran">@foreach ($expenseCategories as $cat)<option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>@endforeach</optgroup>
                    @endif
                    @if ($savingCategories->isNotEmpty())
                        <optgroup label="Tabungan">@foreach ($savingCategories as $cat)<option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>@endforeach</optgroup>
                    @endif
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="budget_percentage" class="block text-xs font-medium text-slate-600 mb-1">Porsi (%)</label>
                <input type="number" id="budget_percentage" name="percentage" value="{{ old('percentage') }}" step="0.01" min="0.01" max="100" required placeholder="mis. 20" oninput="updateEstimate()" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-3">
                <div class="text-xs font-medium text-slate-500 mb-1">Estimasi Nominal Batas</div>
                <div id="budget-estimate" class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">Rp 0</div>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2 cursor-pointer">Simpan</button>
            </div>
        </form>
        @if ($expenseCategories->isEmpty() && $savingCategories->isEmpty())
            <p class="text-xs text-amber-700 mt-2">Belum ada kategori pengeluaran atau tabungan. Tambahkan dulu di menu <a href="{{ route('categories.index') }}" class="underline font-semibold">Kategori</a>.</p>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @if (count($summary['budget_items']) === 0)
            <div class="p-8 text-center text-sm text-slate-500">Belum ada porsi anggaran pada <strong>{{ $summary['month_label'] }}</strong>.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kategori</th><th class="px-4 py-3 text-right">Porsi</th><th class="px-4 py-3 text-right">Batas (Rp)</th>
                            <th class="px-4 py-3 text-right">Realisasi (Rp)</th><th class="px-4 py-3 w-48">Pemakaian</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($summary['budget_items'] as $item)
                            @php
                                $barWidth = min(100, max(0, $item['usage_pct']));
                                $barColor = match($item['status']) { 'danger' => 'bg-rose-500', 'warning' => 'bg-amber-400', 'no_income' => 'bg-slate-300', default => 'bg-emerald-500' };
                                $badgeClass = match($item['status']) { 'danger' => 'bg-rose-50 text-rose-700 border-rose-200', 'warning' => 'bg-amber-50 text-amber-800 border-amber-200', 'no_income' => 'bg-slate-100 text-slate-600 border-slate-200', default => 'bg-emerald-50 text-emerald-700 border-emerald-200' };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2 font-medium text-slate-800"><span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $item['category']->color }}"></span><span>{{ $item['category']->name }}</span></div>
                                    <div class="text-xs text-slate-400 pl-4">{{ ucfirst($item['category']->type) }}</div>
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-slate-700 whitespace-nowrap">{{ number_format($item['percentage'], 2, ',', '.') }}%</td>
                                <td class="px-4 py-3 text-right text-slate-700 whitespace-nowrap">Rp {{ number_format($item['limit_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900 whitespace-nowrap">Rp {{ number_format($item['realized_amount'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-between text-xs text-slate-600 mb-1">
                                        <span>{{ $item['status'] === 'no_income' ? '-' : number_format($item['usage_pct'], 1, ',', '.').'%' }}</span>
                                        <span>Sisa: Rp {{ number_format($item['remaining_amount'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden"><div class="h-full {{ $barColor }} rounded-full" style="width: {{ $barWidth }}%"></div></div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap"><span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeClass }}">{{ $item['status_label'] }}</span></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="prefillBudget({{ $item['category']->id }}, {{ $item['percentage'] }})" class="text-xs font-medium text-slate-600 hover:text-emerald-700 px-2 py-1 rounded-lg hover:bg-slate-100 cursor-pointer">Ubah</button>
                                        <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" data-name="{{ $item['category']->name }}" onsubmit="return confirm('Hapus porsi anggaran untuk ' + this.dataset.name + '?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-800 px-2 py-1 rounded-lg hover:bg-rose-50 cursor-pointer">Hapus</button>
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
    const totalIncome = @json((float) $summary['total_income']);
    function updateEstimate() {
        const pct = parseFloat(document.getElementById('budget_percentage').value) || 0;
        document.getElementById('budget-estimate').textContent = 'Rp ' + Math.round(totalIncome * (pct / 100)).toLocaleString('id-ID');
    }
    function prefillBudget(categoryId, percentage) {
        document.getElementById('budget_category_id').value = String(categoryId);
        document.getElementById('budget_percentage').value = percentage;
        updateEstimate();
        document.getElementById('budget-form-card').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    updateEstimate();
</script>
@endpush