@extends('layouts.app')
@section('title', 'Laporan Arus Kas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Laporan Arus Kas</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.cash-flow', array_merge(request()->query(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('reports.cash-flow.print', request()->query()) }}" class="btn btn-success btn-sm" target="_blank">
            <i class="fas fa-print me-1"></i> Cetak
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.cash-flow') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary btn-sm">
                    <i class="fas fa-filter me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card success">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pemasukan</div>
                <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($grandSales, 0, ',', '.') }}</h4>
                <small class="text-muted">Dari penjualan tunai & non-tunai</small>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card danger">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pengeluaran</div>
                <h4 class="fw-bold mb-0 text-danger">Rp {{ number_format($grandExpenses, 0, ',', '.') }}</h4>
                <small class="text-muted">Biaya operasional yang sudah disetujui</small>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card" style="border-left-color: {{ $grandNet >= 0 ? '#198754' : '#dc3545' }};">
            <div class="card-body">
                <div class="text-muted small mb-1">Arus Kas Bersih</div>
                <h4 class="fw-bold mb-0 {{ $grandNet >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format(abs($grandNet), 0, ',', '.') }}
                    <small>{{ $grandNet >= 0 ? '(Surplus)' : '(Defisit)' }}</small>
                </h4>
                <small class="text-muted">Pemasukan - Pengeluaran</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Grafik Arus Kas</h6>
            </div>
            <div class="card-body">
                <canvas id="cashFlowChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Metode Pembayaran</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentBreakdown as $pm)
                        <tr>
                            <td>
                                @php
                                    $labels = ['cash' => 'Tunai', 'card' => 'Kartu', 'transfer' => 'Transfer', 'ewallet' => 'E-Wallet', 'mixed' => 'Campuran', 'gift_card' => 'Gift Card'];
                                @endphp
                                <span class="badge bg-info">{{ $labels[$pm->payment_method] ?? ucfirst($pm->payment_method) }}</span>
                            </td>
                            <td class="text-end fw-semibold">Rp {{ number_format($pm->total, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $pm->count }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">-</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Pengeluaran per Kategori</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenseByCategory as $ec)
                        <tr>
                            <td>{{ $ec->expenseCategory->name ?? '-' }}</td>
                            <td class="text-end fw-semibold text-danger">Rp {{ number_format($ec->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted">-</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Detail Arus Kas Harian</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th class="text-end">Pemasukan</th>
                        <th class="text-end">Pengeluaran</th>
                        <th class="text-end">Arus Kas Bersih</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-center">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cashFlow as $day)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $day['date'] }}</td>
                            <td class="text-end text-success fw-semibold">Rp {{ number_format($day['sales'], 0, ',', '.') }}</td>
                            <td class="text-end text-danger">Rp {{ number_format($day['expenses'], 0, ',', '.') }}</td>
                            <td class="text-end fw-bold {{ $day['net'] >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($day['net'], 0, ',', '.') }}
                            </td>
                            <td class="text-center">{{ $day['tx_count'] }}</td>
                            <td class="text-center">{{ $day['exp_count'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr class="fw-bold">
                        <td colspan="2">TOTAL</td>
                        <td class="text-end text-success">Rp {{ number_format($grandSales, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($grandExpenses, 0, ',', '.') }}</td>
                        <td class="text-end {{ $grandNet >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($grandNet, 0, ',', '.') }}
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('cashFlowChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartDates) !!},
        datasets: [
            {
                label: 'Pemasukan',
                data: {!! json_encode($chartSales) !!},
                backgroundColor: 'rgba(25,135,84,0.7)',
                borderRadius: 4,
            },
            {
                label: 'Pengeluaran',
                data: {!! json_encode($chartExpenses) !!},
                backgroundColor: 'rgba(220,53,69,0.7)',
                borderRadius: 4,
            },
            {
                label: 'Arus Kas Bersih',
                data: {!! json_encode($chartNet) !!},
                type: 'line',
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#0d6efd',
                borderWidth: 2,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { usePointStyle: true, boxWidth: 8 }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') }
            }
        }
    }
});
</script>
@endsection
