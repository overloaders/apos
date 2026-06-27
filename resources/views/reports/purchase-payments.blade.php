@extends('layouts.app')
@section('title', 'Laporan Pembayaran PO')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Laporan Pembayaran Purchase Order</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.purchase-payments.print', request()->query()) }}" class="btn btn-info btn-sm" target="_blank">
            <i class="fas fa-print mr-1"></i> Cetak
        </a>
        <a href="{{ route('reports.purchase-payments', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-file-csv mr-1"></i> Export CSV
        </a>
        <a href="{{ route('reports.purchase-payments', array_merge(request()->query(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel mr-1"></i> Export Excel
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.purchase-payments') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Supplier</label>
                <select name="supplier_id" class="form-control form-control-sm">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" {{ $supplierId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Status Bayar</label>
                <select name="payment_status" class="form-control form-control-sm">
                    <option value="">Semua</option>
                    <option value="unpaid" {{ $paymentStatus == 'unpaid' ? 'selected' : '' }}>Belum</option>
                    <option value="partial" {{ $paymentStatus == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-filter mr-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card primary">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Nilai PO</div>
                <h4 class="fw-bold mb-0">Rp {{ number_format($totalAmount ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card success">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Terbayar</div>
                <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($totalPaid ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card summary-card danger">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Sisa Hutang</div>
                <h4 class="fw-bold mb-0 text-danger">Rp {{ number_format($totalRemaining ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Detail Pembayaran PO</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Tanggal</th>
                        <th>No PO</th>
                        <th>Supplier</th>
                        <th class="text-center">Status Bayar</th>
                        <th class="text-end">Total PO</th>
                        <th class="text-end">Terbayar</th>
                        <th class="text-end">Sisa</th>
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
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $o->order_date->format('d/m/Y') }}</td>
                            <td><code>{{ $o->code }}</code></td>
                            <td>{{ $o->supplier->name ?? '-' }}</td>
                            <td class="text-center">
                                @if($o->payment_status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($o->payment_status === 'partial')
                                    <span class="badge bg-warning text-dark">Partial</span>
                                @else
                                    <span class="badge bg-danger">Belum</span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($o->paid_amount, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold {{ $o->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($o->remaining_amount, 0, ',', '.') }}
                            </td>
                            <td>{{ $o->paid_at ? $o->paid_at->format('d/m/Y H:i') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-file-invoice fa-2x mb-2 d-block"></i>Tidak ada data pembayaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($orders->count())
                <tfoot class="table-light">
                    <tr class="fw-bold" style="border-top:3px solid #000;background:#e9ecef;">
                        <td colspan="5" style="font-size:14px;">GRAND TOTAL</td>
                        <td class="text-end" style="font-size:14px;">Rp {{ number_format($gTotal, 0, ',', '.') }}</td>
                        <td class="text-end" style="font-size:14px;">Rp {{ number_format($gPaid, 0, ',', '.') }}</td>
                        <td class="text-end" style="font-size:14px;">Rp {{ number_format($gRemain, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
