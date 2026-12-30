<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Services\FinanceSummaryService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request, FinanceSummaryService $summaryService): View
    {
        $now = now();
        $summary = $summaryService->getMonthSummary($request->user()->id, (int) $request->query('month', $now->month), (int) $request->query('year', $now->year));
        $eligible = Category::where('user_id', $request->user()->id)->whereIn('type', ['pengeluaran', 'tabungan'])->orderBy('type')->orderBy('name')->get();

        return view('budgets.index', [
            'summary' => $summary,
            'months' => FinanceSummaryService::getIndonesianMonths(),
            'expenseCategories' => $eligible->where('type', 'pengeluaran')->values(),
            'savingCategories' => $eligible->where('type', 'tabungan')->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;
        $validated = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where(fn ($q) => $q->where('user_id', $userId)->whereIn('type', ['pengeluaran', 'tabungan']))],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'percentage' => ['required', 'numeric', 'min:0.01', 'max:100'],
        ], [
            'category_id.required' => 'Pilih kategori anggaran.',
            'category_id.exists' => 'Anggaran hanya berlaku untuk kategori pengeluaran atau tabungan.',
            'percentage.min' => 'Persentase minimal 0.01%.',
            'percentage.max' => 'Persentase maksimal 100%.',
        ]);

        Budget::updateOrCreate(
            ['user_id' => $userId, 'category_id' => $validated['category_id'], 'month' => (int) $validated['month'], 'year' => (int) $validated['year']],
            ['percentage' => $validated['percentage']]
        );

        return redirect()->route('budgets.index', ['month' => $validated['month'], 'year' => $validated['year']])->with('success', 'Porsi anggaran berhasil disimpan.');
    }

    public function copyPrevious(Request $request): RedirectResponse
    {
        $validated = $request->validate(['month' => ['required', 'integer', 'min:1', 'max:12'], 'year' => ['required', 'integer', 'min:2000', 'max:2100']]);
        $userId = $request->user()->id;
        $targetMonth = (int) $validated['month'];
        $targetYear = (int) $validated['year'];
        $previous = Carbon::createFromDate($targetYear, $targetMonth, 1)->subMonth();

        $prevBudgets = Budget::where('user_id', $userId)->where('month', $previous->month)->where('year', $previous->year)->get();
        if ($prevBudgets->isEmpty()) {
            return redirect()->route('budgets.index', ['month' => $targetMonth, 'year' => $targetYear])->with('error', 'Belum ada pengaturan anggaran pada bulan sebelumnya.');
        }

        $copied = 0;
        foreach ($prevBudgets as $prev) {
            $b = Budget::firstOrCreate(
                ['user_id' => $userId, 'category_id' => $prev->category_id, 'month' => $targetMonth, 'year' => $targetYear],
                ['percentage' => $prev->percentage]
            );
            if ($b->wasRecentlyCreated) $copied++;
        }

        return redirect()->route('budgets.index', ['month' => $targetMonth, 'year' => $targetYear])->with('success', $copied.' porsi anggaran berhasil disalin dari bulan sebelumnya.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        abort_if((int) $budget->user_id !== (int) $request->user()->id, 403);
        $month = $budget->month;
        $year = $budget->year;
        $budget->delete();
        return redirect()->route('budgets.index', ['month' => $month, 'year' => $year])->with('success', 'Porsi anggaran berhasil dihapus.');
    }
}