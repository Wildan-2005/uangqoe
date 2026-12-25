<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['all', 'active', 'inactive'], true) ? $status : 'all';
        $role = (string) $request->query('role', 'all');
        $role = in_array($role, ['all', 'pengguna', 'admin'], true) ? $role : 'all';

        // Hanya mengambil data akun (tanpa mengakses transaksi/anggaran/kategori pengguna)
        $query = User::query()
            ->select(['id', 'name', 'username', 'role', 'is_active', 'created_at']);

        if ($q !== '') {
            $like = '%'.strtolower($q).'%';
            $query->where(function ($sub) use ($like) {
                $sub->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$like]);
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        $stats = [
            'total_all' => User::count(),
            'total_users' => User::where('role', 'pengguna')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', [
            'users' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString(),
            'stats' => $stats,
            'q' => $q,
            'status' => $status,
            'role' => $role,
        ]);
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Anda tidak dapat menonaktifkan akun sendiri yang sedang digunakan.');
        }

        if ($user->isAdmin() && $user->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Harus ada minimal satu akun admin yang aktif.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $message = $user->is_active
            ? 'Akun @'.$user->username.' berhasil diaktifkan kembali.'
            : 'Akun @'.$user->username.' berhasil dinonaktifkan dan sesinya ditutup.';

        return redirect()->route('admin.dashboard')->with('success', $message);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        if ($user->id !== $request->user()->id) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Password untuk akun @'.$user->username.' berhasil direset.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun admin terakhir tidak dapat dihapus.');
        }

        $username = $user->username;
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $user->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Akun @'.$username.' beserta seluruh data terkait berhasil dihapus.');
    }
}