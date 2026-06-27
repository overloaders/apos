@extends('layouts.app')
@section('title', 'Closing Harian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Closing Harian</h4>
</div>

@if(!$isTodayClosed)
<div class="card mb-4 border-success">
    <div class="card-body">
        <form method="POST" action="{{ route('finance.closings.close') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Tanggal Closing</label>
                <input type="date" name="closing_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Catatan</label>
                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Opsional">
            </div>
            <div class="col-md-2">
                <button class="btn btn-success btn-sm w-100">
                    <i class="fas fa-lock me-1"></i> Tutup Hari Ini
                </button>
            </div>
        </form>
    </div>
</div>
@else
<div class="alert alert-success mb-4">
    <i class="fas fa-check-circle me-1"></i> Hari ini sudah di-closing.
</div>
@endif

@if(!empty($pendingClosings))
<div class="card mb-4 border-warning">
    <div class="card-header">
        <h6 class="mb-0 fw-bold text-warning">
            <i class="fas fa-exclamation-triangle me-1"></i> Tanggal Belum Di-closing
        </h6>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            @foreach($pendingClosings as $date)
                @if($date !== date('Y-m-d'))
                <form method="POST" action="{{ route('finance.closings.close') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="closing_date" value="{{ $date }}">
                    <button class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-lock-open me-1"></i> {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                    </button>
                </form>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Riwayat Closing</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-end">Penjualan</th>
                        <th class="text-end">Pengeluaran</th>
                        <th class="text-end">HPP</th>
                        <th class="text-end">Laba Kotor</th>
                        <th class="text-end">Laba Bersih</th>
                        <th>Status</th>
                        <th>Di-closing oleh</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($closings as $closing)
                        <tr>
                            <td>{{ $closing->closing_date->format('d/m/Y') }}</td>
                            <td class="text-end">Rp {{ number_format($closing->total_sales, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($closing->total_expenses, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($closing->total_cogs, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold {{ $closing->gross_profit >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($closing->gross_profit, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-bold {{ $closing->net_profit >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($closing->net_profit, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($closing->isClosed())
                                    <span class="badge bg-success">Closed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Reopened</span>
                                @endif
                            </td>
                            <td>{{ $closing->closer->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('finance.closings.show', $closing) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-lock fa-2x mb-2 d-block"></i>Belum ada closing harian
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $closings->withQueryString()->links() }}
    </div>
</div>
@endsection
