@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Panel Admin &mdash; Manajemen Akun</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kelola daftar pengguna, status aktif akun, reset password, dan penghapusan akun.</p>
    </div>

    <div class="mb-5 rounded-xl bg-sky-50 border border-sky-200 px-4 py-3 text-sm text-sky-800">
        <strong>Catatan Privasi:</strong> Panel admin hanya menampilkan informasi akun dan tidak mengakses kategori, anggaran, maupun nominal transaksi pribadi pengguna lain.
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Akun</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_all'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Pengguna Biasa</div>
            <div class="text-2xl font-bold text-sky-700 mt-1">{{ $stats['total_users'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Akun Aktif</div>
            <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['active'] }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wide">Akun Nonaktif</div>
            <div class="text-2xl font-bold text-rose-700 mt-1">{{ $stats['inactive'] }}</div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm mb-5">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-5">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Nama / Username</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="contoh: budi, userdemo..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-600 mb-1">Role</label>
                <select name="role" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="all" @selected($role === 'all')>Semua</option>
                    <option value="pengguna" @selected($role === 'pengguna')>Pengguna</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium py-2 cursor-pointer">Filter</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">Tidak ada akun pengguna yang cocok dengan filter.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Daftar</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            @php $isSelf = $u->id === auth()->id(); @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-medium text-slate-900 whitespace-nowrap">
                                    {{ $u->name }}
                                    @if ($isSelf)
                                        <span class="ml-1 text-xs font-normal text-slate-400">(Anda)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">&#64;{{ $u->username }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $u->role === 'admin' ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $u->created_at?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                data-name="{{ $u->name }}"
                                                data-username="{{ $u->username }}"
                                                data-url="{{ route('admin.users.reset-password', $u) }}"
                                                onclick="openResetModal(this)"
                                                class="text-xs font-medium text-sky-700 hover:bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-200 cursor-pointer">
                                            Reset Password
                                        </button>

                                        @if (! $isSelf)
                                            <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}"
                                                  data-msg="{{ $u->is_active ? 'Nonaktifkan akun @'.$u->username.'?' : 'Aktifkan kembali akun @'.$u->username.'?' }}"
                                                  onsubmit="return confirm(this.dataset.msg)">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border cursor-pointer {{ $u->is_active ? 'text-amber-800 border-amber-200 hover:bg-amber-50' : 'text-emerald-700 border-emerald-200 hover:bg-emerald-50' }}">
                                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                                  data-msg="Hapus permanen akun @{{ $u->username }} beserta seluruh data pribadinya?"
                                                  onsubmit="return confirm(this.dataset.msg)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium text-rose-700 hover:bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200 cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
        @endif
    </div>

    <div id="reset-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-lg w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold text-slate-900">Reset Password Akun</h3>
                <button type="button" onclick="closeResetModal()" class="text-slate-400 hover:text-slate-700 text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <p class="text-sm text-slate-500 mb-4">Atur password baru untuk <strong id="reset-target-label" class="text-slate-800"></strong>.</p>

            <form id="reset-form" method="POST" action="" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="reset_password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                    <input type="password" id="reset_password" name="password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="reset_password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" id="reset_password_confirmation" name="password_confirmation" minlength="6" required placeholder="Ulangi password baru" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeResetModal()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="rounded-xl bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 text-sm font-medium cursor-pointer">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openResetModal(btn) {
        document.getElementById('reset-form').action = btn.dataset.url;
        document.getElementById('reset-target-label').textContent = btn.dataset.name + ' (@' + btn.dataset.username + ')';
        document.getElementById('reset_password').value = '';
        document.getElementById('reset_password_confirmation').value = '';
        const modal = document.getElementById('reset-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeResetModal() {
        const modal = document.getElementById('reset-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush