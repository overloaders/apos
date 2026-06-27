@extends('layouts.app')
@section('title', 'Laporan Pengeluaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Laporan Pengeluaran</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.expenses', array_merge(request()->query(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('reports.expenses.print', request()->query()) }}" class="btn btn-success btn-sm" target="_blank">
            <i class="fas fa-print me-1"></i> Cetak
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.expenses') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold small">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Kode/Deskripsi" value="{{ request('search') }}">
            </div>
            <div class="col-md-1">
                <button class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-filter me-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card primary">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Pengeluaran</div>
                <h4 class="fw-bold mb-0">Rp {{ number_format($summary->total_amount ?? 0, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card success">
            <div class="card-body">
                <div class="text-muted small mb-1">Jumlah Transaksi</div>
                <h4 class="fw-bold mb-0">{{ $summary->total_count ?? 0 }}</h4>
            </div>
        </div>
    </div>
    @foreach($categoryBreakdown->take(3) as $cb)
    <div class="col-xl-3 col-md-6">
        <div class="card summary-card warning">
            <div class="card-body">
                <div class="text-muted small mb-1">{{ $cb->name }}</div>
                <h4 class="fw-bold mb-0">{{ $cb->expenses_count }}</h4>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold">Detail Pengeluaran</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                            <td><code>{{ $expense->code }}</code></td>
                            <td>{{ $expense->expenseCategory->name ?? '-' }}</td>
                            <td>{{ $expense->description ?? '-' }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($expense->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($expense->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>Tidak ada data pengeluaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($expenses->count())
                <tfoot class="table-light">
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">TOTAL</td>
                        <td class="text-end">Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $expenses->withQueryString()->links() }}
    </div>
</div>
@endsection
