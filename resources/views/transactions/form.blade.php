@extends('layouts.app')

@php
    $isEdit = $transaction !== null;
    $currentType = old('type', $selectedType);
    $currentType = in_array($currentType, ['pemasukan', 'pengeluaran', 'tabungan'], true) ? $currentType : 'pengeluaran';
    $currentCategoryId = (string) old('category_id', $isEdit ? $transaction->category_id : '');
    $currentDirection = old('saving_direction', $isEdit ? ($transaction->saving_direction ?? 'setor') : 'setor');
    $currentDate = old('transaction_date', $isEdit ? $transaction->transaction_date?->format('Y-m-d') : now()->toDateString());
    $currentDescription = old('description', $isEdit ? $transaction->description : '');

    $rawAmount = old('amount', $isEdit ? $transaction->amount : '');
    $currentAmount = '';
    if ($rawAmount !== '' && $rawAmount !== null) {
        $digits = preg_replace('/\D/', '', preg_replace('/[.,]00$/', '', (string) $rawAmount));
        $currentAmount = $digits !== '' ? number_format((float) $digits, 0, ',', '.') : '';
    }

    $todayStr = now()->toDateString();
    $yesterdayStr = now()->subDay()->toDateString();
@endphp

@section('title', $isEdit ? 'Ubah Transaksi' : 'Tambah Transaksi')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4 sm:mb-6">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-slate-500 hover:text-slate-800 transition">
                &larr; Kembali ke daftar transaksi
            </a>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 mt-1">
                {{ $isEdit ? 'Ubah Transaksi' : 'Catat Transaksi Baru' }}
            </h1>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="POST" action="{{ $isEdit ? route('transactions.update', $transaction) : route('transactions.store') }}" class="space-y-5">
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <!-- Pilihan Jenis Transaksi (Segmented Buttons Ramah Jempol) -->
                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-2">Jenis Transaksi</span>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="type" value="pengeluaran" class="peer sr-only" @checked($currentType === 'pengeluaran')>
                            <span class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-slate-50 py-2.5 px-2 text-xs sm:text-sm font-semibold text-slate-600 peer-checked:bg-rose-50 peer-checked:border-rose-500 peer-checked:text-rose-700 transition text-center">
                                Pengeluaran
                            </span>
                        </label>
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="type" value="pemasukan" class="peer sr-only" @checked($currentType === 'pemasukan')>
                            <span class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-slate-50 py-2.5 px-2 text-xs sm:text-sm font-semibold text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-700 transition text-center">
                                Pemasukan
                            </span>
                        </label>
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="type" value="tabungan" class="peer sr-only" @checked($currentType === 'tabungan')>
                            <span class="flex flex-col items-center justify-center rounded-xl border border-slate-200 bg-slate-50 py-2.5 px-2 text-xs sm:text-sm font-semibold text-slate-600 peer-checked:bg-sky-50 peer-checked:border-sky-500 peer-checked:text-sky-700 transition text-center">
                                Tabungan
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Arah Tabungan -->
                <div id="saving-direction-wrapper" class="{{ $currentType === 'tabungan' ? '' : 'hidden' }}">
                    <span class="block text-sm font-medium text-slate-700 mb-2">Arah Tabungan</span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="saving_direction" value="setor" class="peer sr-only" @checked($currentDirection === 'setor')>
                            <span class="flex flex-col items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-center text-slate-600 peer-checked:bg-sky-50 peer-checked:border-sky-500 peer-checked:text-sky-700 transition">
                                <span class="text-sm font-bold">Setor</span>
                                <span class="text-[11px] opacity-80">Menambah saldo</span>
                            </span>
                        </label>
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="saving_direction" value="tarik" class="peer sr-only" @checked($currentDirection === 'tarik')>
                            <span class="flex flex-col items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-center text-slate-600 peer-checked:bg-amber-50 peer-checked:border-amber-500 peer-checked:text-amber-700 transition">
                                <span class="text-sm font-bold">Tarik</span>
                                <span class="text-[11px] opacity-80">Mengambil saldo</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Nominal Rupiah + Pemisah Titik + Tombol Cepat -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700 mb-1.5">Nominal</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-500">Rp</span>
                        <input type="text" id="amount" name="amount" value="{{ $currentAmount }}"
                            inputmode="numeric" autocomplete="off" data-rupiah required
                            placeholder="0"
                            class="w-full rounded-xl border border-slate-300 bg-white pl-12 pr-4 py-3 text-lg font-bold tracking-tight text-slate-900 tabular-nums focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                        <button type="button" data-add-amount="10000" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 transition cursor-pointer">+10rb</button>
                        <button type="button" data-add-amount="25000" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 transition cursor-pointer">+25rb</button>
                        <button type="button" data-add-amount="50000" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 transition cursor-pointer">+50rb</button>
                        <button type="button" data-add-amount="100000" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-700 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 transition cursor-pointer">+100rb</button>
                        <button type="button" id="clear-amount-btn" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-500 hover:bg-rose-50 hover:border-rose-200 hover:text-rose-600 active:scale-95 transition cursor-pointer ml-auto">Reset</button>
                    </div>
                </div>

                <!-- Kategori & Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="category_id" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <span id="category-color-dot" class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                                <span>Kategori</span>
                            </label>
                            <a href="{{ route('categories.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline">+ Kelola</a>
                        </div>
                        <select id="category_id" name="category_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"></select>
                        <p id="category-empty-note" class="hidden text-xs text-amber-700 mt-1.5">
                            Belum ada kategori untuk jenis ini. Tambahkan dulu di menu Kategori.
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="transaction_date" class="block text-sm font-medium text-slate-700">Tanggal</label>
                            <div class="flex items-center gap-1.5">
                                <button type="button" data-set-date="{{ $todayStr }}" class="text-[11px] font-semibold text-emerald-600 hover:underline cursor-pointer">Hari ini</button>
                                <span class="text-slate-300 text-xs">&bull;</span>
                                <button type="button" data-set-date="{{ $yesterdayStr }}" class="text-[11px] font-semibold text-slate-500 hover:underline cursor-pointer">Kemarin</button>
                            </div>
                        </div>
                        <input type="date" id="transaction_date" name="transaction_date" value="{{ $currentDate }}" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="text" id="description" name="description" value="{{ $currentDescription }}" maxlength="255" placeholder="Contoh: Makan siang, bayar kos, transfer gaji"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-2">
                    <a href="{{ route('transactions.index') }}"
                        class="w-full sm:w-auto text-center rounded-xl border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="w-full sm:w-auto rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-6 py-3 text-sm font-semibold shadow-sm transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var allCategories = @json($categoriesPayload);
        var typeRadios = document.querySelectorAll('input[name="type"]');
        var categorySelect = document.getElementById('category_id');
        var categoryDot = document.getElementById('category-color-dot');
        var emptyNote = document.getElementById('category-empty-note');
        var savingWrapper = document.getElementById('saving-direction-wrapper');
        var savingRadios = savingWrapper.querySelectorAll('input[name="saving_direction"]');
        var amountInput = document.getElementById('amount');
        var dateInput = document.getElementById('transaction_date');
        var clearBtn = document.getElementById('clear-amount-btn');
        var initialCategoryId = @json($currentCategoryId);

        function getSelectedType() {
            for (var i = 0; i < typeRadios.length; i++) {
                if (typeRadios[i].checked) return typeRadios[i].value;
            }
            return 'pengeluaran';
        }

        function updateCategoryDot() {
            if (!categoryDot || !categorySelect) return;
            var opt = categorySelect.options[categorySelect.selectedIndex];
            var color = (opt && opt.dataset && opt.dataset.color) ? opt.dataset.color : '#94a3b8';
            categoryDot.style.backgroundColor = color;
        }

        function syncFormByType(preferredCategoryId) {
            var selectedType = getSelectedType();
            var filtered = allCategories.filter(function (c) { return c.type === selectedType; });

            categorySelect.innerHTML = '';
            if (filtered.length === 0) {
                var emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = '-- Belum ada kategori --';
                emptyOpt.dataset.color = '#94a3b8';
                categorySelect.appendChild(emptyOpt);
                emptyNote.classList.remove('hidden');
            } else {
                emptyNote.classList.add('hidden');
                filtered.forEach(function (c) {
                    var opt = document.createElement('option');
                    opt.value = String(c.id);
                    opt.textContent = c.name;
                    opt.dataset.color = c.color || '#64748b';
                    if (preferredCategoryId && String(c.id) === String(preferredCategoryId)) {
                        opt.selected = true;
                    }
                    categorySelect.appendChild(opt);
                });
            }

            updateCategoryDot();

            var isSaving = selectedType === 'tabungan';
            savingWrapper.classList.toggle('hidden', !isSaving);
            for (var j = 0; j < savingRadios.length; j++) {
                savingRadios[j].disabled = !isSaving;
            }
        }

        for (var i = 0; i < typeRadios.length; i++) {
            typeRadios[i].addEventListener('change', function () {
                syncFormByType('');
            });
        }
        categorySelect.addEventListener('change', updateCategoryDot);
        syncFormByType(initialCategoryId);

        // Tombol cepat tambah nominal
        function formatDots(val) {
            if (window.formatRupiah) return window.formatRupiah(val);
            var d = String(val || '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
            return d ? d.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
        }
        function parseDigits(val) {
            if (window.parseRupiah) return window.parseRupiah(val);
            return String(val || '').replace(/\D/g, '');
        }

        document.querySelectorAll('[data-add-amount]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!amountInput) return;
                var addVal = parseInt(btn.getAttribute('data-add-amount'), 10) || 0;
                var curr = parseInt(parseDigits(amountInput.value), 10) || 0;
                amountInput.value = formatDots(curr + addVal);
                amountInput.focus();
            });
        });
        if (clearBtn && amountInput) {
            clearBtn.addEventListener('click', function () {
                amountInput.value = '';
                amountInput.focus();
            });
        }

        // Tombol cepat tanggal
        document.querySelectorAll('[data-set-date]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (dateInput) dateInput.value = btn.getAttribute('data-set-date');
            });
        });
    })();
</script>
@endpush