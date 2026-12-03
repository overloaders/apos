@extends('layouts.app')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">{{ isset($product) ? 'Edit Produk' : 'Tambah Produk' }}</h4>
    <a href="{{ route('master.products.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ isset($product) ? route('master.products.update', $product) : route('master.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Barcode <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" class="form-control @error('barcode') is-invalid @enderror" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}" required>
                        <button class="btn btn-outline-secondary" type="button" id="generateBarcode">
                            <i class="fas fa-qrcode"></i> Generate
                        </button>
                        @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $product->name ?? '') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <select class="form-select @error('category_id') is-invalid @enderror" name="category_id" id="categorySelect" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories ?? [] as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary" type="button" id="addCategoryBtn" title="Tambah Kategori Baru">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Merek</label>
                    <div class="input-group">
                        <select class="form-select" name="brand_id" id="brandSelect">
                            <option value="">Pilih Merek</option>
                            @foreach($brands ?? [] as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary" type="button" id="addBrandBtn" title="Tambah Merek Baru">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <select class="form-select @error('unit_id') is-invalid @enderror" name="unit_id" id="unitSelect" required>
                            <option value="">Pilih Satuan</option>
                            @foreach($units ?? [] as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $product->unit_id ?? '') == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary" type="button" id="addUnitBtn" title="Tambah Satuan Baru">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    @error('unit_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga Beli <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control @error('cost_price') is-invalid @enderror" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? '') }}" min="0" required>
                        @error('cost_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control @error('selling_price') is-invalid @enderror" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? '') }}" min="0" required>
                        @error('selling_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga Member</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" name="member_price" value="{{ old('member_price', $product->member_price ?? '') }}" min="0">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Stok Minimum</label>
                    <input type="number" class="form-control @error('min_stock') is-invalid @enderror" name="min_stock" value="{{ old('min_stock', $product->min_stock ?? 5) }}" min="0">
                    @error('min_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Gambar</label>
                    <input type="file" class="form-control" name="image" accept="image/*">
                    @if(!empty($product->image))
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" style="max-height:120px;border-radius:8px;">
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select class="form-select" name="is_active">
                        <option value="1" {{ old('is_active', $product->is_active ?? 1) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $product->is_active ?? 1) ? '' : 'selected' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('master.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<!-- Modal Tambah Kategori Baru -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="categoryForm" method="POST">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Kategori Baru</h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="newCategoryName" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" name="description" id="newCategoryDesc" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveCategoryBtn">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Satuan Baru -->
<div class="modal fade" id="unitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="unitForm" method="POST">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Satuan Baru</h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Satuan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="newUnitName" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Simbol</label>
                        <input type="text" class="form-control" name="symbol" id="newUnitSymbol" placeholder="Contoh: kg, pcs, ltr" maxlength="20">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveUnitBtn">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Merek Baru -->
<div class="modal fade" id="brandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="brandForm" method="POST">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Merek Baru</h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Merek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="newBrandName" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" name="description" id="newBrandDesc" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveBrandBtn">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Generate Barcode
    document.getElementById('generateBarcode').addEventListener('click', function() {
        var barcode = 'BRG' + Date.now().toString().slice(-10);
        document.querySelector('input[name="barcode"]').value = barcode;
    });

    /**
     * Reusable handler for inline create modals (Kategori, Satuan, Merek)
     * @param {Object} cfg
     * @param {string} cfg.addBtnId       - ID tombol + untuk membuka modal
     * @param {string} cfg.modalId        - ID modal
     * @param {string} cfg.formId         - ID form di dalam modal
     * @param {string} cfg.saveBtnId      - ID tombol submit di modal
     * @param {string} cfg.nameInputId    - ID input nama
     * @param {string} cfg.selectId       - ID select yang akan diupdate
     * @param {string} cfg.route          - URL route untuk AJAX POST
     * @param {string} cfg.label          - Label untuk toast (e.g. "Kategori")
     * @param {string} cfg.errorLabel     - Label error (e.g. "kategori")
     * @param {string} cfg.responseKey    - Key response JSON (e.g. "category")
     * @param {Array}  cfg.extraFields    - [{ name, id }] field tambahan
     */
    function initInlineCreate(cfg) {
        // Open modal
        document.getElementById(cfg.addBtnId).addEventListener('click', function() {
            document.getElementById(cfg.nameInputId).value = '';
            (cfg.extraFields || []).forEach(function(f) {
                document.getElementById(f.id).value = '';
            });
            $('#' + cfg.modalId).modal('show');
            setTimeout(function() {
                document.getElementById(cfg.nameInputId).focus();
            }, 500);
        });

        // Submit via AJAX
        document.getElementById(cfg.formId).addEventListener('submit', function(e) {
            e.preventDefault();

            var name = document.getElementById(cfg.nameInputId).value.trim();
            if (!name) return;

            var btn = document.getElementById(cfg.saveBtnId);
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

            var data = { name: name, _token: '{{ csrf_token() }}' };
            (cfg.extraFields || []).forEach(function(f) {
                data[f.name] = document.getElementById(f.id).value.trim();
            });

            $.ajax({
                url: cfg.route,
                method: 'POST',
                data: data,
                success: function(response) {
                    if (response.success && response[cfg.responseKey]) {
                        var item = response[cfg.responseKey];
                        var select = document.getElementById(cfg.selectId);
                        var option = document.createElement('option');
                        option.value = item.id;
                        option.text = item.name;
                        option.selected = true;
                        select.appendChild(option);

                        showToast(cfg.label + ' "' + item.name + '" berhasil ditambahkan', 'success');
                    }
                    $('#' + cfg.modalId).modal('hide');
                    resetSaveBtn();
                },
                error: function(xhr) {
                    resetSaveBtn();

                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var msg = '';
                        for (var key in errors) {
                            msg += errors[key].join('<br>');
                        }
                        showToast(msg, 'error');
                    } else {
                        showToast('Terjadi kesalahan saat menyimpan ' + cfg.errorLabel, 'error');
                    }
                }
            });

            function resetSaveBtn() {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan';
            }
        });

        // Reset button on modal close
        $('#' + cfg.modalId).on('hidden.bs.modal', function() {
            var btn = document.getElementById(cfg.saveBtnId);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i>Simpan';
        });
    }

    // Initialize inline create for all three fields
    initInlineCreate({
        addBtnId: 'addCategoryBtn',
        modalId: 'categoryModal',
        formId: 'categoryForm',
        saveBtnId: 'saveCategoryBtn',
        nameInputId: 'newCategoryName',
        selectId: 'categorySelect',
        route: '{{ route("master.categories.store") }}',
        label: 'Kategori',
        errorLabel: 'kategori',
        responseKey: 'category',
        extraFields: [{ name: 'description', id: 'newCategoryDesc' }]
    });

    initInlineCreate({
        addBtnId: 'addUnitBtn',
        modalId: 'unitModal',
        formId: 'unitForm',
        saveBtnId: 'saveUnitBtn',
        nameInputId: 'newUnitName',
        selectId: 'unitSelect',
        route: '{{ route("master.units.store") }}',
        label: 'Satuan',
        errorLabel: 'satuan',
        responseKey: 'unit',
        extraFields: [{ name: 'symbol', id: 'newUnitSymbol' }]
    });

    initInlineCreate({
        addBtnId: 'addBrandBtn',
        modalId: 'brandModal',
        formId: 'brandForm',
        saveBtnId: 'saveBrandBtn',
        nameInputId: 'newBrandName',
        selectId: 'brandSelect',
        route: '{{ route("master.brands.store") }}',
        label: 'Merek',
        errorLabel: 'merek',
        responseKey: 'brand',
        extraFields: [{ name: 'description', id: 'newBrandDesc' }]
    });
</script>
@endsection
