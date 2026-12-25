<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\FinanceSummaryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function monthlyPdf(Request $request, FinanceSummaryService $summaryService): Response
    {
        $now = now('Asia/Jakarta');
        $user = $request->user();
        $month = (int) $request->query('month', $now->month);
        $year = (int) $request->query('year', $now->year);

        $summary = $summaryService->getMonthSummary($user->id, $month, $year);

        $transactions = Transaction::with('category')
            ->where('user_id', $user->id)
            ->whereDate('transaction_date', '>=', $summary['start_date'])
            ->whereDate('transaction_date', '<=', $summary['end_date'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $totalExpense = (float) $summary['total_expense'];
        $expenseBreakdown = collect($summary['expense_by_category'])
            ->map(function ($item) use ($totalExpense) {
                $item['share_pct'] = $totalExpense > 0
                    ? ($item['total'] / $totalExpense) * 100
                    : 0.0;

                return $item;
            })
            ->all();

        $pdf = Pdf::loadView('reports.monthly_pdf', [
            'user' => $user,
            'summary' => $summary,
            'transactions' => $transactions,
            'expenseBreakdown' => $expenseBreakdown,
            'printedAt' => now('Asia/Jakarta')->format('d/m/Y H:i').' WIB',
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-uangqoe-'.$summary['year'].'-'.str_pad((string) $summary['month'], 2, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($filename);
    }
}