<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\FinanceSummaryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, FinanceSummaryService $summaryService): View
    {
        $now = now();
        $summary = $summaryService->getMonthSummary(
            $request->user()->id,
            (int) $request->query('month', $now->month),
            (int) $request->query('year', $now->year)
        );

        $recentTransactions = Transaction::with('category')
            ->where('user_id', $request->user()->id)
            ->whereDate('transaction_date', '>=', $summary['start_date'])
            ->whereDate('transaction_date', '<=', $summary['end_date'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard.index', [
            'summary' => $summary,
            'months' => FinanceSummaryService::getIndonesianMonths(),
            'recentTransactions' => $recentTransactions,
        ]);
    }
}