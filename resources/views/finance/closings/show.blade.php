@extends('layouts.app')
@section('title', 'Detail Closing - ' . $closing->closing_date->format('d/m/Y'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Detail Closing {{ $closing->closing_date->format('d/m/Y') }}</h4>
    <div>
        @if($closing->isClosed())
        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#reopenModal">
            <i class="fas fa-unlock me-1"></i> Buka Kembali
        </button>
        @endif
        <a href="{{ route('finance.closings.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card primary">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Penjualan</div>
                <h4 class="fw-bold mb-0">Rp {{ number_format($closing->total_sales, 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $closing->sale_count }} transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card danger">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pengeluaran</div>
                <h4 class="fw-bold mb-0">Rp {{ number_format($closing->total_expenses, 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $closing->expense_count }} transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card warning">
            <div class="card-body">
                <div class="text-muted small mb-1">HPP</div>
                <h4 class="fw-bold mb-0">Rp {{ number_format($closing->total_cogs, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card" style="border-left: 4px solid {{ $closing->net_profit >= 0 ? '#198754' : '#dc3545' }};">
            <div class="card-body">
                <div class="text-muted small mb-1">Laba Bersih</div>
                <h4 class="fw-bold mb-0" style="color: {{ $closing->net_profit >= 0 ? '#198754' : '#dc3545' }};">
                    Rp {{ number_format($closing->net_profit, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

@if($closing->payment_breakdown || $closing->expense_breakdown)
<div class="row g-3 mb-4">
    @if($closing->payment_breakdown)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Rincian Metode Pembayaran</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($closing->payment_breakdown as $method => $data)
                        <tr>
                            <td>{{ ucfirst($method) }}</td>
                            <td class="text-center">{{ $data['count'] }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($closing->expense_breakdown)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">Rincian Pengeluaran per Kategori</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($closing->expense_breakdown as $category => $data)
                        <tr>
                            <td>{{ $category }}</td>
                            <td class="text-center">{{ $data['count'] }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Informasi Closing</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            @if($closing->isClosed())
                                <span class="badge bg-success">Closed</span>
                            @else
                                <span class="badge bg-warning text-dark">Reopened</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Di-closing oleh</td>
                        <td>{{ $closing->closer->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Waktu Closing</td>
                        <td>{{ $closing->closed_at ? $closing->closed_at->format('d/m/Y H:i:s') : '-' }}</td>
                    </tr>
                    @if($closing->notes)
                    <tr>
                        <td class="text-muted">Catatan</td>
                        <td>{{ $closing->notes }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            @if($closing->isReopened())
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr>
                        <td class="text-muted">Di-reopen oleh</td>
                        <td>{{ $closing->reopenedBy->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Waktu Reopen</td>
                        <td>{{ $closing->reopened_at ? $closing->reopened_at->format('d/m/Y H:i:s') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alasan Reopen</td>
                        <td>{{ $closing->reopen_reason }}</td>
                    </tr>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

@if($closing->isClosed())
<div class="modal fade" id="reopenModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('finance.closings.reopen', $closing) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buka Kembali Closing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Membuka kembali closing akan memungkinkan perubahan data pada tanggal ini.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan <span class="text-danger">*</span></label>
                        <textarea name="reopen_reason" class="form-control" rows="3" required placeholder="Jelaskan alasan pembukaan kembali"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-unlock me-1"></i> Buka Kembali
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
