@extends('layouts.app')

@section('title', 'Kategori')

@php
    $sections = [
        'pemasukan' => ['title' => 'Pemasukan', 'fullTitle' => 'Kategori Pemasukan', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'pengeluaran' => ['title' => 'Pengeluaran', 'fullTitle' => 'Kategori Pengeluaran', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
        'tabungan' => ['title' => 'Tabungan', 'fullTitle' => 'Kategori Tabungan', 'badge' => 'bg-sky-50 text-sky-700 border-sky-200'],
    ];
    $colorPresets = ['#10b981', '#0ea5e9', '#6366f1', '#f43f5e', '#f59e0b', '#ec4899', '#14b8a6', '#64748b'];
    $defaultColor = strtolower((string) old('color', '#10b981'));
@endphp

@section('content')
    <div class="mb-4 sm:mb-6">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Kategori Keuangan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            Tambahkan dan kelola jenis pemasukan, pengeluaran, serta tabungan sesuai kebutuhan Anda.
        </p>
    </div>

    <!-- Form Tambah Kategori -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm mb-5 sm:mb-6">
        <h2 class="text-sm sm:text-base font-semibold text-slate-900 mb-3">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="name" class="block text-xs font-medium text-slate-600 mb-1.5">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        placeholder="misal: Kopi, Bonus, Investasi"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div class="grid grid-cols-12 sm:col-span-5 gap-3 items-end">
                    <div class="col-span-8">
                        <label for="type" class="block text-xs font-medium text-slate-600 mb-1.5">Jenis</label>
                        <select id="type" name="type" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <option value="pengeluaran" @selected(old('type', 'pengeluaran') === 'pengeluaran')>Pengeluaran</option>
                            <option value="pemasukan" @selected(old('type') === 'pemasukan')>Pemasukan</option>
                            <option value="tabungan" @selected(old('type') === 'tabungan')>Tabungan</option>
                        </select>
                    </div>
                    <div class="col-span-4">
                        <label for="color" class="block text-xs font-medium text-slate-600 mb-1.5">Warna</label>
                        <input type="color" id="color" name="color" value="{{ $defaultColor }}"
                            class="w-full h-[42px] rounded-xl border border-slate-300 p-1 bg-white cursor-pointer">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit"
                        class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-sm font-semibold py-2.5 shadow-sm transition cursor-pointer">
                        + Tambah
                    </button>
                </div>
            </div>

            <!-- Pilihan Warna Cepat -->
            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                <span class="text-[11px] font-medium text-slate-400">Warna cepat:</span>
                @foreach ($colorPresets as $presetHex)
                    <button type="button" data-color-target="color" data-color-value="{{ $presetHex }}"
                        aria-label="Pilih warna {{ $presetHex }}"
                        class="w-6 h-6 rounded-full border border-black/10 hover:scale-110 active:scale-95 transition cursor-pointer"
                        style="background-color: {{ $presetHex }}"></button>
                @endforeach
            </div>
        </form>
    </div>

    <!-- Tab Filter Cepat Khusus Mobile -->
    <div class="flex lg:hidden items-center gap-2 overflow-x-auto pb-1 mb-3 -mx-1 px-1">
        <button type="button" data-cat-tab="all"
            class="cat-tab-btn whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border transition shrink-0 bg-slate-900 text-white border-slate-900 shadow-sm cursor-pointer">
            Semua ({{ $grouped['pemasukan']->count() + $grouped['pengeluaran']->count() + $grouped['tabungan']->count() }})
        </button>
        @foreach ($sections as $key => $meta)
            <button type="button" data-cat-tab="{{ $key }}"
                class="cat-tab-btn whitespace-nowrap px-3.5 py-1.5 rounded-full text-xs font-semibold border transition shrink-0 bg-white text-slate-600 border-slate-200 hover:bg-slate-100 cursor-pointer">
                {{ $meta['title'] }} ({{ $grouped[$key]->count() }})
            </button>
        @endforeach
    </div>

    <!-- Daftar Kategori per Jenis -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5">
        @foreach ($sections as $key => $meta)
            <div data-cat-section="{{ $key }}" class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900">{{ $meta['fullTitle'] }}</h2>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $meta['badge'] }}">
                        {{ $grouped[$key]->count() }}
                    </span>
                </div>

                @if ($grouped[$key]->isEmpty())
                    <p class="text-xs sm:text-sm text-slate-400 py-4 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        Belum ada kategori {{ strtolower($meta['title']) }}.
                    </p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($grouped[$key] as $cat)
                            <li class="py-3 flex items-center justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-center shrink-0">
                                        <span class="w-3.5 h-3.5 rounded-full border border-black/10" style="background-color: {{ $cat->color }}"></span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-slate-800 truncate">{{ $cat->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $cat->transactions_count }} transaksi</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                        data-name="{{ $cat->name }}"
                                        data-type="{{ $cat->type }}"
                                        data-color="{{ $cat->color }}"
                                        data-locked="{{ ($cat->transactions_count > 0 || $cat->budgets_count > 0) ? '1' : '0' }}"
                                        data-url="{{ route('categories.update', $cat) }}"
                                        onclick="openEditModal(this)"
                                        class="px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 active:scale-95 text-xs font-semibold text-slate-700 transition cursor-pointer">
                                        Ubah
                                    </button>
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" data-name="{{ $cat->name }}"
                                        onsubmit="return confirm('Hapus kategori ' + this.dataset.name + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 active:scale-95 text-xs font-semibold text-rose-700 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Modal Ubah Kategori (Bottom Sheet di Mobile / Centered Modal di Desktop) -->
    <div id="edit-modal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-slate-900/50 backdrop-blur-sm p-0 sm:p-4">
        <div class="bg-white border border-slate-200 rounded-t-3xl sm:rounded-2xl shadow-xl w-full max-w-md p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Ubah Kategori</h3>
                <button type="button" onclick="closeEditModal()" aria-label="Tutup modal"
                    class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700 text-xl leading-none transition cursor-pointer">
                    &times;
                </button>
            </div>
            <form id="edit-form" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_type_hidden" name="type" value="">

                <div>
                    <label for="edit_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori</label>
                    <input type="text" id="edit_name" name="name" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label for="edit_type_select" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis</label>
                    <select id="edit_type_select" onchange="document.getElementById('edit_type_hidden').value = this.value"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm disabled:bg-slate-100 disabled:text-slate-500">
                        <option value="pengeluaran">Pengeluaran</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="tabungan">Tabungan</option>
                    </select>
                    <p id="edit_type_note" class="hidden text-xs text-amber-700 mt-1.5">
                        Jenis dikunci karena kategori sudah dipakai pada transaksi/anggaran.
                    </p>
                </div>

                <div>
                    <label for="edit_color" class="block text-sm font-medium text-slate-700 mb-1.5">Warna</label>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <input type="color" id="edit_color" name="color"
                            class="w-16 h-10 rounded-xl border border-slate-300 p-1 bg-white cursor-pointer shrink-0">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach ($colorPresets as $presetHex)
                                <button type="button" data-color-target="edit_color" data-color-value="{{ $presetHex }}"
                                    aria-label="Pilih warna {{ $presetHex }}"
                                    class="w-6 h-6 rounded-full border border-black/10 hover:scale-110 active:scale-95 transition cursor-pointer"
                                    style="background-color: {{ $presetHex }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="w-full sm:w-auto rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="w-full sm:w-auto rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-5 py-2.5 text-sm font-semibold shadow-sm transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditModal(btn) {
        var isLocked = btn.dataset.locked === '1';
        document.getElementById('edit-form').action = btn.dataset.url;
        document.getElementById('edit_name').value = btn.dataset.name;
        document.getElementById('edit_type_select').value = btn.dataset.type;
        document.getElementById('edit_type_hidden').value = btn.dataset.type;
        document.getElementById('edit_type_select').disabled = isLocked;
        document.getElementById('edit_type_note').classList.toggle('hidden', !isLocked);
        document.getElementById('edit_color').value = btn.dataset.color;

        var m = document.getElementById('edit-modal');
        m.classList.remove('hidden');
        m.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeEditModal() {
        var m = document.getElementById('edit-modal');
        if (!m) return;
        m.classList.add('hidden');
        m.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    (function () {
        var modal = document.getElementById('edit-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeEditModal();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeEditModal();
        });

        // Tombol warna cepat
        document.querySelectorAll('[data-color-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-color-target'));
                if (target) target.value = btn.getAttribute('data-color-value');
            });
        });

        // Tab filter cepat khusus mobile
        var tabs = document.querySelectorAll('.cat-tab-btn');
        var sections = document.querySelectorAll('[data-cat-section]');
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var selected = tab.getAttribute('data-cat-tab');

                tabs.forEach(function (t) {
                    var active = t === tab;
                    t.classList.toggle('bg-slate-900', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('border-slate-900', active);
                    t.classList.toggle('shadow-sm', active);
                    t.classList.toggle('bg-white', !active);
                    t.classList.toggle('text-slate-600', !active);
                    t.classList.toggle('border-slate-200', !active);
                });

                sections.forEach(function (sec) {
                    var show = selected === 'all' || sec.getAttribute('data-cat-section') === selected;
                    sec.classList.toggle('hidden', !show);
                    sec.classList.toggle('lg:block', !show);
                });
            });
        });
    })();
</script>
@endpush