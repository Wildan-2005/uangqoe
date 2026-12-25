@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kategori Keuangan</h1>
        <p class="text-sm text-slate-500 mt-0.5">Tambahkan dan kelola jenis pemasukan, pengeluaran, serta tabungan sesuai kebutuhan Anda.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm mb-6">
        <h2 class="text-sm font-semibold text-slate-900 mb-3">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="sm:col-span-5">
                <label for="name" class="block text-xs font-medium text-slate-600 mb-1">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="misal: Kopi, Bonus, Investasi" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-3">
                <label for="type" class="block text-xs font-medium text-slate-600 mb-1">Jenis</label>
                <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="pengeluaran" @selected(old('type') === 'pengeluaran')>Pengeluaran</option>
                    <option value="pemasukan" @selected(old('type') === 'pemasukan')>Pemasukan</option>
                    <option value="tabungan" @selected(old('type') === 'tabungan')>Tabungan</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="color" class="block text-xs font-medium text-slate-600 mb-1">Warna</label>
                <input type="color" id="color" name="color" value="{{ old('color', '#10b981') }}" class="w-full h-10 rounded-xl border border-slate-300 p-1 bg-white cursor-pointer">
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2.5 cursor-pointer">Tambah</button>
            </div>
        </form>
    </div>

    @php
        $sections = [
            'pemasukan' => ['title' => 'Kategori Pemasukan', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'pengeluaran' => ['title' => 'Kategori Pengeluaran', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'tabungan' => ['title' => 'Kategori Tabungan', 'badge' => 'bg-sky-50 text-sky-700 border-sky-200'],
        ];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        @foreach ($sections as $key => $meta)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold text-slate-900">{{ $meta['title'] }}</h2>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full border {{ $meta['badge'] }}">{{ $grouped[$key]->count() }}</span>
                </div>
                @if ($grouped[$key]->isEmpty())
                    <p class="text-sm text-slate-400 py-3">Belum ada kategori.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($grouped[$key] as $cat)
                            <li class="py-2.5 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-3.5 h-3.5 rounded-full shrink-0 border border-black/10" style="background-color: {{ $cat->color }}"></span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-slate-800 truncate">{{ $cat->name }}</div>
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
                                            class="text-xs font-medium text-slate-600 hover:text-emerald-700 px-2 py-1 rounded-lg hover:bg-slate-100 cursor-pointer">Ubah</button>
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" data-name="{{ $cat->name }}" onsubmit="return confirm('Hapus kategori ' + this.dataset.name + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-800 px-2 py-1 rounded-lg hover:bg-rose-50 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>

    <div id="edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-lg w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-slate-900">Ubah Kategori</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <form id="edit-form" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_type_hidden" name="type" value="">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                    <input type="text" id="edit_name" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="edit_type_select" class="block text-sm font-medium text-slate-700 mb-1">Jenis</label>
                    <select id="edit_type_select" onchange="document.getElementById('edit_type_hidden').value = this.value" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm disabled:bg-slate-100 disabled:text-slate-500">
                        <option value="pengeluaran">Pengeluaran</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="tabungan">Tabungan</option>
                    </select>
                    <p id="edit_type_note" class="hidden text-xs text-amber-700 mt-1">Jenis dikunci karena kategori sudah dipakai pada transaksi/anggaran.</p>
                </div>
                <div>
                    <label for="edit_color" class="block text-sm font-medium text-slate-700 mb-1">Warna</label>
                    <input type="color" id="edit_color" name="color" class="w-24 h-10 rounded-xl border border-slate-300 p-1 bg-white cursor-pointer">
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-sm font-medium cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditModal(btn) {
        const isLocked = btn.dataset.locked === '1';
        document.getElementById('edit-form').action = btn.dataset.url;
        document.getElementById('edit_name').value = btn.dataset.name;
        document.getElementById('edit_type_select').value = btn.dataset.type;
        document.getElementById('edit_type_hidden').value = btn.dataset.type;
        document.getElementById('edit_type_select').disabled = isLocked;
        document.getElementById('edit_type_note').classList.toggle('hidden', !isLocked);
        document.getElementById('edit_color').value = btn.dataset.color;
        const m = document.getElementById('edit-modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeEditModal() {
        const m = document.getElementById('edit-modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endpush