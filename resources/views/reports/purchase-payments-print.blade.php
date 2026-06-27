<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran PO</title>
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
        .summary span { display: inline-block; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; }
        .badge { padding: 1px 4px; font-size: 8px; border-radius: 2px; }
        .bg-success { background: #d4edda; }
        .bg-warning { background: #fff3cd; }
        .bg-danger { background: #f8d7da; }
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
        <h2>{{ $settings->company_name ?? 'LAPORAN PEMBAYARAN PO' }}</h2>
        <p>{{ $settings->address ?? '' }}</p>
        <p>Telp: {{ $settings->phone ?? '' }}</p>
        <hr>
        <p>Periode: {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>

    <div class="summary">
        <span>Total Nilai PO: Rp {{ number_format($totalAmount ?? 0, 0, ',', '.') }}</span>
        <span>Total Terbayar: Rp {{ number_format($totalPaid ?? 0, 0, ',', '.') }}</span>
        <span>Total Sisa: Rp {{ number_format($totalRemaining ?? 0, 0, ',', '.') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>No PO</th>
                <th>Supplier</th>
                <th>Status</th>
                <th class="text-right">Total</th>
                <th class="text-right">Terbayar</th>
                <th class="text-right">Sisa</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php $gTotal = 0; $gPaid = 0; $gRemain = 0; @endphp
            @forelse($orders as $o)
                @php
                    $gTotal += $o->total;
                    $gPaid += $o->paid_amount;
                    $gRemain += $o->remaining_amount;
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $o->order_date->format('d/m/Y') }}</td>
                    <td>{{ $o->code }}</td>
                    <td>{{ $o->supplier->name ?? '-' }}</td>
                    <td class="text-center">
                        @if($o->payment_status === 'paid')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($o->payment_status === 'partial')
                            <span class="badge bg-warning">Partial</span>
                        @else
                            <span class="badge bg-danger">Belum</span>
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($o->paid_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($o->remaining_amount, 0, ',', '.') }}</td>
                    <td>{{ $o->paid_at ? $o->paid_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
        @if($orders->count())
        <tfoot>
            <tr class="grand-total">
                <td colspan="5">GRAND TOTAL</td>
                <td class="text-right">Rp {{ number_format($gTotal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($gPaid, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($gRemain, 0, ',', '.') }}</td>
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
