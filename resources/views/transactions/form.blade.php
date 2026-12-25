@extends('layouts.app')

@php
    $isEdit = $transaction !== null;
    $currentType = old('type', $selectedType);
    $currentType = in_array($currentType, ['pemasukan', 'pengeluaran', 'tabungan'], true) ? $currentType : 'pengeluaran';
    $currentCategoryId = (string) old('category_id', $isEdit ? $transaction->category_id : '');
    $currentDirection = old('saving_direction', $isEdit ? ($transaction->saving_direction ?? 'setor') : 'setor');
    $currentDate = old('transaction_date', $isEdit ? $transaction->transaction_date?->format('Y-m-d') : now()->toDateString());
    $currentAmount = old('amount', $isEdit ? (float) $transaction->amount : '');
    $currentDescription = old('description', $isEdit ? $transaction->description : '');
@endphp

@section('title', $isEdit ? 'Ubah Transaksi' : 'Tambah Transaksi')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">&larr; Kembali ke daftar transaksi</a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 mt-1">{{ $isEdit ? 'Ubah Transaksi' : 'Catat Transaksi Baru' }}</h1>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <form method="POST" action="{{ $isEdit ? route('transactions.update', $transaction) : route('transactions.store') }}" class="space-y-4">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Jenis Transaksi</label>
                    <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm">
                        <option value="pengeluaran" @selected($currentType === 'pengeluaran')>Pengeluaran</option>
                        <option value="pemasukan" @selected($currentType === 'pemasukan')>Pemasukan</option>
                        <option value="tabungan" @selected($currentType === 'tabungan')>Tabungan</option>
                    </select>
                </div>

                <div id="saving-direction-wrapper" class="{{ $currentType === 'tabungan' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Arah Tabungan</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="saving_direction" value="setor" @checked($currentDirection === 'setor')>
                            <span><strong>Setor</strong> (Menambah)</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="saving_direction" value="tarik" @checked($currentDirection === 'tarik')>
                            <span><strong>Tarik</strong> (Mengambil)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori</label>
                        <a href="{{ route('categories.index') }}" class="text-xs font-medium text-emerald-600 hover:underline">+ Tambah kategori baru</a>
                    </div>
                    <select id="category_id" name="category_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm"></select>
                    <p id="category-empty-note" class="hidden text-xs text-amber-700 mt-1">Belum ada kategori untuk jenis ini. Tambahkan dulu di menu Kategori.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                        <input type="number" id="amount" name="amount" value="{{ $currentAmount }}" step="any" min="1" required placeholder="contoh: 50000" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="transaction_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="transaction_date" name="transaction_date" value="{{ $currentDate }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Keterangan (opsional)</label>
                    <input type="text" id="description" name="description" value="{{ $currentDescription }}" maxlength="255" placeholder="Catatan singkat transaksi" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3">
                    <a href="{{ route('transactions.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                    <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 text-sm font-medium cursor-pointer">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const allCategories = @json($categoriesPayload);
    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category_id');
    const emptyNote = document.getElementById('category-empty-note');
    const savingWrapper = document.getElementById('saving-direction-wrapper');
    const savingRadios = savingWrapper.querySelectorAll('input[name="saving_direction"]');
    const initialCategoryId = @json($currentCategoryId);

    function syncFormByType(preferredCategoryId) {
        const selectedType = typeSelect.value;
        const filtered = allCategories.filter(c => c.type === selectedType);
        categorySelect.innerHTML = '';
        if (filtered.length === 0) {
            const opt = document.createElement('option');
            opt.value = ''; opt.textContent = '-- Belum ada kategori --';
            categorySelect.appendChild(opt);
            emptyNote.classList.remove('hidden');
        } else {
            emptyNote.classList.add('hidden');
            filtered.forEach(c => {
                const opt = document.createElement('option');
                opt.value = String(c.id); opt.textContent = c.name;
                if (preferredCategoryId && String(c.id) === String(preferredCategoryId)) opt.selected = true;
                categorySelect.appendChild(opt);
            });
        }
        const isSaving = selectedType === 'tabungan';
        savingWrapper.classList.toggle('hidden', !isSaving);
        savingRadios.forEach(r => { r.disabled = !isSaving; });
    }
    typeSelect.addEventListener('change', () => syncFormByType(''));
    syncFormByType(initialCategoryId);
</script>
@endpush