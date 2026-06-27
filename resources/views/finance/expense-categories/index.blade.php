@extends('layouts.app')
@section('title', 'Kategori Pengeluaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Kategori Pengeluaran</h4>
    <button class="btn btn-primary" data-toggle="modal" data-target="#categoryModal">
        <i class="fas fa-plus me-1"></i>Tambah Kategori
    </button>
</div>


<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-muted">{{ $category->description ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning" title="Edit"
                                    data-toggle="modal" data-target="#categoryModal"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('finance.expense-categories.destroy', $category) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus" data-confirm="Hapus kategori ini?"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-tags fa-2x mb-2 d-block"></i>Belum ada data kategori
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($categories, 'hasPages') && $categories->hasPages())
    <div class="card-footer d-flex justify-content-center">{{ $categories->links() }}</div>
    @endif
</div>

<!-- Modal Create/Edit -->
<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('finance.expense-categories.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="category_id">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Tambah Kategori</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="field_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="field_description" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#categoryModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var isEdit = button.data('id') !== undefined;

        $('#modalTitle').text(isEdit ? 'Edit Kategori' : 'Tambah Kategori');
        $('#btnSubmit').text(isEdit ? 'Perbarui' : 'Simpan');
        $('#category_id').val(isEdit ? button.data('id') : '');
        $('#field_name').val(isEdit ? button.data('name') : '');
        $('#field_description').val(isEdit ? button.data('description') : '');
    });

    $('#categoryModal').on('hidden.bs.modal', function() {
        $('#category_id').val('');
        $('#field_name').val('');
        $('#field_description').val('');
        $('#modalTitle').text('Tambah Kategori');
        $('#btnSubmit').text('Simpan');
    });
});
</script>
@endsection
