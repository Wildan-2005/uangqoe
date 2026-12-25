<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;

class FinanceSummaryService
{
    public static function getIndonesianMonths(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }

    public function getMonthSummary(int $userId, int $month, int $year): array
    {
        $month = max(1, min(12, $month));
        $year = max(2000, min(2100, $year));

        $months = self::getIndonesianMonths();
        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $periodEnd = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereDate('transaction_date', '>=', $periodStart)
            ->whereDate('transaction_date', '<=', $periodEnd)
            ->get();

        $totalIncome = (float) $transactions->where('type', 'pemasukan')->sum(fn ($t) => (float) $t->amount);
        $totalExpense = (float) $transactions->where('type', 'pengeluaran')->sum(fn ($t) => (float) $t->amount);
        $savingDeposit = (float) $transactions->where('type', 'tabungan')->where('saving_direction', 'setor')->sum(fn ($t) => (float) $t->amount);
        $savingWithdraw = (float) $transactions->where('type', 'tabungan')->where('saving_direction', 'tarik')->sum(fn ($t) => (float) $t->amount);

        $netSavingMonth = $savingDeposit - $savingWithdraw;
        $remainingBalance = $totalIncome - $totalExpense - $savingDeposit + $savingWithdraw;

        $cumulativeDeposit = (float) Transaction::where('user_id', $userId)
            ->where('type', 'tabungan')->where('saving_direction', 'setor')
            ->whereDate('transaction_date', '<=', $periodEnd)->sum('amount');

        $cumulativeWithdraw = (float) Transaction::where('user_id', $userId)
            ->where('type', 'tabungan')->where('saving_direction', 'tarik')
            ->whereDate('transaction_date', '<=', $periodEnd)->sum('amount');

        $expenseByCategory = $transactions->where('type', 'pengeluaran')->groupBy('category_id')
            ->map(fn ($group) => [
                'category_id' => $group->first()->category?->id,
                'name' => $group->first()->category?->name ?? 'Tanpa Kategori',
                'color' => $group->first()->category?->color ?? '#64748b',
                'total' => (float) $group->sum(fn ($t) => (float) $t->amount),
            ])->sortByDesc('total')->values()->all();

        $incomeByCategory = $transactions->where('type', 'pemasukan')->groupBy('category_id')
            ->map(fn ($group) => [
                'category_id' => $group->first()->category?->id,
                'name' => $group->first()->category?->name ?? 'Tanpa Kategori',
                'color' => $group->first()->category?->color ?? '#10b981',
                'total' => (float) $group->sum(fn ($t) => (float) $t->amount),
            ])->sortByDesc('total')->values()->all();

        $budgets = Budget::with('category')
            ->where('user_id', $userId)->where('month', $month)->where('year', $year)->get()
            ->sortBy(fn ($b) => ($b->category?->type === 'tabungan' ? '1-' : '0-').strtolower($b->category?->name ?? ''))
            ->values();

        $budgetItems = [];
        $alerts = [];

        foreach ($budgets as $budget) {
            $category = $budget->category;
            if (! $category) {
                continue;
            }

            $percentage = (float) $budget->percentage;
            $limitAmount = $totalIncome > 0 ? ($totalIncome * ($percentage / 100)) : 0.0;

            if ($category->type === 'tabungan') {
                $catDep = (float) $transactions->where('category_id', $category->id)->where('type', 'tabungan')->where('saving_direction', 'setor')->sum(fn ($t) => (float) $t->amount);
                $catWd = (float) $transactions->where('category_id', $category->id)->where('type', 'tabungan')->where('saving_direction', 'tarik')->sum(fn ($t) => (float) $t->amount);
                $realizedAmount = $catDep - $catWd;
            } else {
                $realizedAmount = (float) $transactions->where('category_id', $category->id)->where('type', 'pengeluaran')->sum(fn ($t) => (float) $t->amount);
            }

            if ($totalIncome <= 0) {
                $usagePct = 0.0;
                $status = 'no_income';
                $statusLabel = 'Menunggu Pemasukan';
            } else {
                $usagePct = $limitAmount > 0 ? ($realizedAmount / $limitAmount) * 100 : ($realizedAmount > 0 ? 100.01 : 0.0);
                if ($usagePct > 100) {
                    $status = 'danger';
                    $statusLabel = 'Melebihi Batas';
                } elseif ($usagePct >= 80) {
                    $status = 'warning';
                    $statusLabel = 'Hampir Batas';
                } else {
                    $status = 'safe';
                    $statusLabel = 'Aman';
                }
            }

            $item = [
                'budget' => $budget,
                'category' => $category,
                'percentage' => $percentage,
                'limit_amount' => $limitAmount,
                'realized_amount' => $realizedAmount,
                'remaining_amount' => $limitAmount - $realizedAmount,
                'usage_pct' => $usagePct,
                'status' => $status,
                'status_label' => $statusLabel,
            ];

            $budgetItems[] = $item;
            if (in_array($status, ['warning', 'danger'], true)) {
                $alerts[] = $item;
            }
        }

        usort($alerts, function ($a, $b) {
            $weight = ['danger' => 0, 'warning' => 1];
            return (($weight[$a['status']] ?? 9) <=> ($weight[$b['status']] ?? 9)) ?: ($b['usage_pct'] <=> $a['usage_pct']);
        });

        return [
            'month' => $month,
            'year' => $year,
            'month_label' => $months[$month].' '.$year,
            'start_date' => $periodStart,
            'end_date' => $periodEnd,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'saving_deposit' => $savingDeposit,
            'saving_withdraw' => $savingWithdraw,
            'net_saving_month' => $netSavingMonth,
            'remaining_balance' => $remainingBalance,
            'cumulative_savings' => $cumulativeDeposit - $cumulativeWithdraw,
            'expense_by_category' => $expenseByCategory,
            'income_by_category' => $incomeByCategory,
            'budget_items' => $budgetItems,
            'total_budget_pct' => (float) $budgets->sum(fn ($b) => (float) $b->percentage),
            'alerts' => $alerts,
        ];
    }
}