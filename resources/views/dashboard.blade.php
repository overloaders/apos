@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Dashboard</h4>
    <span class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</span>
</div>

@if(($pendingExpensesCount ?? 0) > 0 || ($pendingPurchaseRequestsCount ?? 0) > 0)
<div class="alert alert-info alert-dismissible fade show">
    <i class="fas fa-info-circle me-1"></i>
    Ada <strong>{{ $pendingExpensesCount ?? 0 }}</strong> pengeluaran menunggu persetujuan
    @if(($pendingPurchaseRequestsCount ?? 0) > 0)
        dan <strong>{{ $pendingPurchaseRequestsCount ?? 0 }}</strong> request pembelian menunggu persetujuan.
    @endif
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Penjualan Hari Ini</div>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($todaySalesTotal ?? 0, 0, ',', '.') }}</h4>
                        <small class="text-muted">{{ $todayTransactionCount ?? 0 }} transaksi</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-shopping-cart text-primary fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Laba Kotor Hari Ini</div>
                        <h4 class="fw-bold mb-0 {{ ($todayGrossProfit ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($todayGrossProfit ?? 0, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted">Dari penjualan - HPP</small>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-chart-line text-success fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card" style="border-left-color: {{ ($todayNetProfit ?? 0) >= 0 ? '#198754' : '#dc3545' }};">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Laba Bersih Hari Ini</div>
                        <h4 class="fw-bold mb-0 {{ ($todayNetProfit ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($todayNetProfit ?? 0, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted">Setelah biaya operasional</small>
                    </div>
                    <div class="rounded-circle p-3" style="background: {{ ($todayNetProfit ?? 0) >= 0 ? 'rgba(25,135,84,0.1)' : 'rgba(220,53,69,0.1)' }};">
                        <i class="fas fa-coins {{ ($todayNetProfit ?? 0) >= 0 ? 'text-success' : 'text-danger' }} fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Stok Menipis</div>
                        <h4 class="fw-bold mb-0">{{ $lowStockCount ?? 0 }}</h4>
                        <small class="text-muted">Produk perlu di-restock</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(($lowStockProducts ?? collect())->count() > 0)
    @include('partials.low-stock-alert')
@endif

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Grafik Penjualan Minggu Ini</h6>
                <span class="text-muted small">Bulan {{ now()->translatedFormat('F') }}: <strong>Rp {{ number_format($monthlySales ?? 0, 0, ',', '.') }}</strong></span>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>

        @if(!empty($monthlyProfitChart) && count($monthlyProfitChart) > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Laba Rugi 6 Bulan Terakhir</h6>
            </div>
            <div class="card-body">
                <canvas id="profitChart" height="80"></canvas>
            </div>
        </div>
        @endif
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Transaksi Terakhir</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentSales as $tx)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small">{{ $tx->code }}</div>
                                <div class="text-muted small">{{ $tx->sale_date->format('d M') }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold small">Rp {{ number_format($tx->total, 0, ',', '.') }}</div>
                                <span class="badge bg-success badge-status">Lunas</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                            Belum ada transaksi hari ini
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        @if(($activeTargets ?? collect())->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Target Penjualan Aktif</h6>
            </div>
            <div class="card-body">
                @foreach($activeTargets as $target)
                    @php $progress = $target->progress; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $target->user->name ?? '-' }}</span>
                            <span>Rp {{ number_format($target->achieved_amount, 0, ',', '.') }} / Rp {{ number_format($target->target_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="progress" style="height:10px;">
                            <div class="progress-bar {{ $progress >= 100 ? 'bg-success' : ($progress >= 50 ? 'bg-primary' : 'bg-warning') }}"
                                role="progressbar"
                                style="width: {{ min($progress, 100) }}%"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">{{ number_format($progress, 1) }}% tercapai ({{ $target->period }})</small>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
@if(($lowStockProducts ?? collect())->count() > 0)
<script>
    Swal.fire({
        icon: 'warning',
        title: 'Stok Menipis',
        html: 'Terdapat <strong>{{ $lowStockProducts->count() }}</strong> produk dengan stok menipis.<br>Segera lakukan pengadaan barang.',
        confirmButtonColor: '#ffc107',
        confirmButtonText: 'OK, Saya Tahu'
    });
</script>
@endif
@php
    $chartLabels = [];
    $chartDataValues = [];
    $start = \Carbon\Carbon::now()->startOfWeek();
    for ($i = 0; $i < 7; $i++) {
        $date = $start->copy()->addDays($i);
        $chartLabels[] = $date->translatedFormat('D');
        $key = $date->toDateString();
        $chartDataValues[] = ($salesChartData[$key] ?? false) ? (float) $salesChartData[$key]->total : 0;
    }
@endphp
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Penjualan (Rp)',
                data: {!! json_encode($chartDataValues) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
            }
        }
    });

    @if(!empty($monthlyProfitChart) && count($monthlyProfitChart) > 0)
    const profitCtx = document.getElementById('profitChart').getContext('2d');
    new Chart(profitCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($monthlyProfitChart, 'month')) !!},
            datasets: [
                {
                    label: 'Penjualan',
                    data: {!! json_encode(array_column($monthlyProfitChart, 'sales')) !!},
                    backgroundColor: 'rgba(13,110,253,0.7)',
                    borderRadius: 4,
                },
                {
                    label: 'Laba Bersih',
                    data: {!! json_encode(array_column($monthlyProfitChart, 'profit')) !!},
                    backgroundColor: 'rgba(25,135,84,0.7)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
            }
        }
    });
    @endif
</script>
@endsection
