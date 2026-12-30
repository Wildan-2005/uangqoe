<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Services\FinanceSummaryService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request, FinanceSummaryService $summaryService): View
    {
        $now = now();
        $userId = (int) $request->user()->id;
        $type = (string) $request->query('type', 'all');
        $type = in_array($type, ['all', 'pemasukan', 'pengeluaran', 'tabungan'], true) ? $type : 'all';
        $q = trim((string) $request->query('q', ''));

        $summary = $summaryService->getMonthSummary(
            $userId,
            (int) $request->query('month', $now->month),
            (int) $request->query('year', $now->year)
        );

        $query = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereDate('transaction_date', '>=', $summary['start_date'])
            ->whereDate('transaction_date', '<=', $summary['end_date']);

        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($q !== '') {
            $query->whereRaw("LOWER(COALESCE(description, '')) LIKE ?", ['%'.strtolower($q).'%']);
        }

        return view('transactions.index', [
            'transactions' => $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(15)->withQueryString(),
            'summary' => $summary,
            'months' => FinanceSummaryService::getIndonesianMonths(),
            'type' => $type,
            'q' => $q,
        ]);
    }

    public function create(Request $request): View
    {
        $selectedType = (string) $request->query('type', 'pengeluaran');
        $selectedType = in_array($selectedType, ['pemasukan', 'pengeluaran', 'tabungan'], true) ? $selectedType : 'pengeluaran';

        return view('transactions.form', [
            'transaction' => null,
            'selectedType' => $selectedType,
            'categoriesPayload' => $this->getCategoriesPayload((int) $request->user()->id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) $request->user()->id;
        $validated = $this->validateTransaction($request, $userId);

        Transaction::create([
            'user_id' => $userId,
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'saving_direction' => $validated['type'] === 'tabungan' ? $validated['saving_direction'] : null,
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'] !== '' ? $validated['description'] : null,
        ]);

        $date = Carbon::parse($validated['transaction_date']);
        return redirect()
            ->route('transactions.index', ['month' => $date->month, 'year' => $date->year])
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        abort_if((int) $transaction->user_id !== (int) $request->user()->id, 403);

        return view('transactions.form', [
            'transaction' => $transaction,
            'selectedType' => $transaction->type,
            'categoriesPayload' => $this->getCategoriesPayload((int) $request->user()->id),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if((int) $transaction->user_id !== (int) $request->user()->id, 403);

        $validated = $this->validateTransaction($request, (int) $request->user()->id);

        $transaction->update([
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'saving_direction' => $validated['type'] === 'tabungan' ? $validated['saving_direction'] : null,
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'] !== '' ? $validated['description'] : null,
        ]);

        $date = Carbon::parse($validated['transaction_date']);
        return redirect()
            ->route('transactions.index', ['month' => $date->month, 'year' => $date->year])
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if((int) $transaction->user_id !== (int) $request->user()->id, 403);

        $date = $transaction->transaction_date;
        $transaction->delete();

        return redirect()
            ->route('transactions.index', [
                'month' => $date?->month ?? now()->month,
                'year' => $date?->year ?? now()->year,
            ])
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validateTransaction(Request $request, int $userId): array
    {
        $rawAmount = trim((string) $request->input('amount', ''));
        $cleanAmount = preg_replace('/\D/', '', preg_replace('/[.,]00$/', '', $rawAmount));

        $request->merge([
            'amount' => $cleanAmount,
            'description' => trim((string) $request->input('description', '')),
        ]);

        return $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran,tabungan'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('user_id', $userId)->where('type', $request->input('type'))),
            ],
            'saving_direction' => ['required_if:type,tabungan', 'nullable', 'in:setor,tarik'],
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak cocok dengan jenis transaksi.',
            'saving_direction.required_if' => 'Pilih arah tabungan (Setor atau Tarik).',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Format nominal tidak valid.',
            'amount.min' => 'Nominal minimal Rp 1.',
        ]);
    }

    private function getCategoriesPayload(int $userId): array
    {
        return Category::where('user_id', $userId)
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'color'])
            ->map(fn ($c) => [
                'id' => (int) $c->id,
                'name' => $c->name,
                'type' => $c->type,
                'color' => $c->color,
            ])
            ->values()
            ->all();
    }
}