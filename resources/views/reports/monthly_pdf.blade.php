<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $summary['month_label'] }}</title>
    <style>
        @page { margin: 16mm 12mm 16mm 12mm; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5px; color: #1e293b; line-height: 1.4; }
        .header-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #059669; padding-bottom: 8px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; color: #059669; margin: 0; }
        .subtitle { font-size: 10px; color: #475569; margin: 2px 0 0 0; }
        .meta { text-align: right; font-size: 8.5px; color: #475569; vertical-align: top; }
        h2 { font-size: 11px; color: #0f172a; border-left: 3px solid #059669; padding-left: 6px; margin: 14px 0 6px 0; }
        table.summary { width: 100%; border-collapse: separate; border-spacing: 5px 0; margin: 0 -5px 10px -5px; }
        table.summary td { border: 1px solid #cbd5e1; background: #f8fafc; padding: 7px 8px; vertical-align: top; width: 25%; }
        .label { font-size: 7.5px; text-transform: uppercase; color: #64748b; }
        .value { font-size: 11px; font-weight: bold; margin-top: 2px; }
        .text-green { color: #047857; }
        .text-red { color: #be123c; }
        .text-blue { color: #0369a1; }
        .text-amber { color: #b45309; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; font-size: 8.5px; color: #334155; }
        table.data td { border: 1px solid #e2e8f0; padding: 4.5px 6px; font-size: 8.5px; vertical-align: top; }
        .right { text-align: right; }
        .center { text-align: center; }
        .badge { display: inline-block; padding: 1px 5px; font-size: 7.5px; font-weight: bold; border-radius: 3px; }
        .b-safe { background: #d1fae5; color: #065f46; }
        .b-warn { background: #fef3c7; color: #92400e; }
        .b-danger { background: #ffe4e6; color: #9f1239; }
        .b-none { background: #e2e8f0; color: #475569; }
        .muted { color: #64748b; font-size: 8px; }
        .footer { margin-top: 16px; border-top: 1px solid #cbd5e1; padding-top: 6px; font-size: 8px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <div class="brand">UangQoe</div>
                <div class="subtitle">Laporan Keuangan Bulanan &mdash; <strong>{{ $summary['month_label'] }}</strong></div>
            </td>
            <td class="meta">
                <div><strong>Pemilik Akun:</strong> {{ $user->name }} (&#64;{{ $user->username }})</div>
                <div><strong>Dicetak pada:</strong> {{ $printedAt }}</div>
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="value text-green">Rp {{ number_format($summary['total_income'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Pengeluaran</div>
                <div class="value text-red">Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Sisa Kas Bulan Ini</div>
                <div class="value {{ $summary['remaining_balance'] < 0 ? 'text-red' : '' }}">Rp {{ number_format($summary['remaining_balance'], 0, ',', '.') }}</div>
                <div class="muted">Tabungan bersih: Rp {{ number_format($summary['net_saving_month'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Saldo Tabungan Kumulatif</div>
                <div class="value text-blue">Rp {{ number_format($summary['cumulative_savings'], 0, ',', '.') }}</div>
                <div class="muted">s.d. akhir {{ $summary['month_label'] }}</div>
            </td>
        </tr>
    </table>

    <h2>1. Realisasi Anggaran Persentase (%)</h2>
    @if (count($summary['budget_items']) === 0)
        <p class="muted">Belum ada porsi anggaran yang diatur untuk periode {{ $summary['month_label'] }}.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="center">Jenis</th>
                    <th class="right">Porsi</th>
                    <th class="right">Batas (Rp)</th>
                    <th class="right">Realisasi (Rp)</th>
                    <th class="right">Pemakaian</th>
                    <th class="center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($summary['budget_items'] as $item)
                    @php
                        $badgeClass = match($item['status']) {
                            'danger' => 'b-danger',
                            'warning' => 'b-warn',
                            'no_income' => 'b-none',
                            default => 'b-safe',
                        };
                    @endphp
                    <tr>
                        <td>{{ $item['category']->name }}</td>
                        <td class="center">{{ ucfirst($item['category']->type) }}</td>
                        <td class="right">{{ number_format($item['percentage'], 2, ',', '.') }}%</td>
                        <td class="right">Rp {{ number_format($item['limit_amount'], 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($item['realized_amount'], 0, ',', '.') }}</td>
                        <td class="right">{{ $item['status'] === 'no_income' ? '-' : number_format($item['usage_pct'], 1, ',', '.').'%' }}</td>
                        <td class="center"><span class="badge {{ $badgeClass }}">{{ $item['status_label'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>2. Ringkasan Pengeluaran per Kategori</h2>
    @if (count($expenseBreakdown) === 0)
        <p class="muted">Belum ada pengeluaran tercatat pada periode ini.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>Kategori Pengeluaran</th>
                    <th class="right">Total (Rp)</th>
                    <th class="right">Porsi Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenseBreakdown as $row)
                    <tr>
                        <td>{{ $row['name'] }}</td>
                        <td class="right">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                        <td class="right">{{ number_format($row['share_pct'], 1, ',', '.') }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>3. Rincian Transaksi ({{ $transactions->count() }} Data)</h2>
    @if ($transactions->isEmpty())
        <p class="muted">Belum ada transaksi tercatat pada periode {{ $summary['month_label'] }}.</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 22%;">Kategori</th>
                    <th style="width: 18%;">Jenis</th>
                    <th>Keterangan</th>
                    <th class="right" style="width: 18%;">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $tx)
                    @php
                        $jenis = $tx->type === 'tabungan'
                            ? 'Tabungan ('.ucfirst($tx->saving_direction ?? 'setor').')'
                            : ucfirst($tx->type);
                        $cls = $tx->type === 'pemasukan'
                            ? 'text-green'
                            : ($tx->type === 'tabungan' ? ($tx->saving_direction === 'tarik' ? 'text-amber' : 'text-blue') : 'text-red');
                    @endphp
                    <tr>
                        <td>{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                        <td>{{ $tx->category?->name ?? 'Tanpa Kategori' }}</td>
                        <td>{{ $jenis }}</td>
                        <td>{{ $tx->description ?: '-' }}</td>
                        <td class="right {{ $cls }}">Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dokumen ini dibuat otomatis oleh aplikasi UangQoe &bull; Periode {{ $summary['month_label'] }} &bull; Setor Tabungan Bulan Ini: Rp {{ number_format($summary['saving_deposit'], 0, ',', '.') }} | Tarik Tabungan: Rp {{ number_format($summary['saving_withdraw'], 0, ',', '.') }}
    </div>
</body>
</html>