<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengeluaran</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 9px; margin: 20px; color: #000; }
        .header { text-align: center; margin-bottom: 15px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 10px; }
        hr { border-top: 1px dashed #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 2px 4px; text-align: left; font-size: 8px; }
        th { background: #f0f0f0; font-weight: bold; text-align: center; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .grand-total td { font-weight: bold; font-size: 12px; border-top: 3px solid #000; background: #f0f0f0; }
        .summary { display: flex; justify-content: space-between; margin: 5px 0; font-size: 9px; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; }
        @media print {
            body { margin: 0; padding: 5px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align:right;margin-bottom:10px">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <div class="header">
        @if($settings->logo)
            <div style="text-align:center;margin-bottom:8px">
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" style="max-height:50px;max-width:100%;border-radius:8px;">
            </div>
        @endif
        <h2>{{ $settings->company_name ?? 'LAPORAN PENGELUARAN' }}</h2>
        <p>{{ $settings->address ?? '' }}</p>
        <p>Telp: {{ $settings->phone ?? '' }}</p>
        <hr>
        <p>Periode: {{ Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} - {{ Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}</p>
    </div>

    <div class="summary">
        <span>Total Pengeluaran: Rp {{ number_format($summary->total_amount ?? 0, 0, ',', '.') }}</span>
        <span>Jumlah Transaksi: {{ $summary->total_count ?? 0 }}</span>
    </div>

    <div style="margin:5px 0;font-size:8px;">
        <strong>Rincian per Kategori:</strong>
        @foreach($categoryBreakdown as $cb)
            <span style="margin-right:10px;">{{ $cb->name }}: {{ $cb->expenses_count }}</span>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                <td>{{ $expense->code }}</td>
                <td>{{ $expense->expenseCategory->name ?? '-' }}</td>
                <td>{{ $expense->description ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($expense->status === 'approved') Disetujui
                    @elseif($expense->status === 'pending') Pending
                    @else Ditolak
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        @if($expenses->count())
        <tfoot>
            <tr class="grand-total">
                <td colspan="5" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <hr>
        <p>Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
