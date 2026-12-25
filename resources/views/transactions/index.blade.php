@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Daftar Transaksi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Periode: <strong class="text-slate-700">{{ $summary['month_label'] }}</strong></p>
        </div>
        <div class="flex flex-wrap items-center gap-2"><a href="{{ route('reports.pdf', ['month' => $summary['month'], 'year' => $summary['year']]) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5">Unduh PDF</a><a href="{{ route('transactions.create') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2.5">+ Tambah Transaksi</a></div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm mb-5">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Bulan</label>
                <select name="month" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach ($months as $num => $label)<option value="{{ $num }}" @selected($summary['month'] === $num)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Tahun</label>
                <input type="number" name="year" value="{{ $summary['year'] }}" min="2000" max="2100" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Jenis</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="all" @selected($type === 'all')>Semua</option>
                    <option value="pemasukan" @selected($type === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($type === 'pengeluaran')>Pengeluaran</option>
                    <option value="tabungan" @selected($type === 'tabungan')>Tabungan</option>
                </select>
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Keterangan</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="contoh: makan siang, gaji..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium py-2 cursor-pointer">Filter</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3">
            <div class="text-xs text-emerald-700 font-medium">Pemasukan Bulan Ini</div>
            <div class="text-lg font-bold text-emerald-800">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3">
            <div class="text-xs text-rose-700 font-medium">Pengeluaran Bulan Ini</div>
            <div class="text-lg font-bold text-rose-800">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-sky-50 border border-sky-200 rounded-xl px-4 py-3">
            <div class="text-xs text-sky-700 font-medium">Tabungan Bersih (Saldo Kumulatif)</div>
            <div class="text-lg font-bold text-sky-800">Rp {{ number_format($summary['net_saving_month'], 0, ',', '.') }} <span class="text-xs font-normal text-sky-600">(Rp {{ number_format($summary['cumulative_savings'], 0, ',', '.') }})</span></div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @if ($transactions->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">Belum ada transaksi yang sesuai filter untuk periode <strong>{{ $summary['month_label'] }}</strong>.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Nominal</th><th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $tx)
                            @php
                                $amountColor = $tx->type === 'pemasukan' ? 'text-emerald-700' : ($tx->type === 'tabungan' ? ($tx->saving_direction === 'tarik' ? 'text-amber-700' : 'text-sky-700') : 'text-rose-700');
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate-800">
                                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $tx->category?->color ?? '#64748b' }}"></span>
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
                                <td class="px-4 py-3 text-right font-semibold whitespace-nowrap {{ $amountColor }}">Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('transactions.edit', $tx) }}" class="text-xs font-medium text-slate-600 hover:text-emerald-700 px-2 py-1 rounded-lg hover:bg-slate-100">Ubah</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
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
            <div class="px-4 py-3 border-t border-slate-100">{{ $transactions->links() }}</div>
        @endif
    </div>
@endsection