@extends('layouts.app')
@section('title', 'Manajemen Role')

@section('styles')
<style>
    .permission-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 6px;
    }
    .permission-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #e9ecef;
        cursor: pointer;
        transition: all .15s ease;
        font-size: 0.85rem;
    }
    .permission-item:hover {
        background: #f8f9fa;
        border-color: #ced4da;
    }
    .permission-item input[type="checkbox"] {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Manajemen Role</h4>
    <button class="btn btn-primary" data-toggle="modal" data-target="#roleModal" onclick="resetRoleForm()">
        <i class="fas fa-plus me-1"></i>Tambah Role
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Role</th>
                        <th>Slug</th>
                        <th>Jumlah User</th>
                        <th>Hak Akses</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles ?? [] as $role)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $role->name }}</td>
                            <td><code>{{ $role->slug }}</code></td>
                            <td><span class="badge bg-primary">{{ $role->users_count ?? 0 }}</span></td>
                            <td>
                                @php $perms = $role->permissions ?? []; @endphp
                                @if(in_array('*', $perms))
                                    <span class="badge bg-success badge-status">Super Admin</span>
                                @elseif(count($perms) > 0)
                                    <span class="badge bg-info badge-status">{{ count($perms) }} izin</span>
                                @else
                                    <span class="badge bg-secondary badge-status">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick='editRole(@json($role))' title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('settings.roles.destroy', $role) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus" data-confirm="Hapus role ini?"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-user-shield fa-2x mb-2 d-block"></i>Belum ada data role
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($roles->hasPages())
        <div class="card-footer">
            {{ $roles->links() }}
        </div>
    @endif
</div>

<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="roleForm" action="{{ route('settings.roles.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="roleMethod" value="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="roleModalLabel">Tambah Role</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Role <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="roleName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Slug</label>
                            <input type="text" class="form-control" id="roleSlugPreview" readonly disabled>
                            <small class="text-muted">Otomatis dari nama role</small>
                        </div>
                    </div>

                    <hr>
                    <label class="form-label fw-bold mb-2">Hak Akses (Permissions)</label>
                    <p class="text-muted small mb-3">Centang izin yang ingin diberikan ke role ini.</p>
                    <div class="permission-grid" id="permissionGrid">
                        @foreach($availablePermissions as $key => $label)
                            <label class="permission-item">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}" class="permission-checkbox">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function resetRoleForm() {
        document.getElementById('roleForm').action = '{{ route("settings.roles.store") }}';
        document.getElementById('roleMethod').value = 'POST';
        document.getElementById('roleModalLabel').textContent = 'Tambah Role';
        document.getElementById('roleName').value = '';
        document.getElementById('roleSlugPreview').value = '';
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
    }

    function editRole(role) {
        document.getElementById('roleForm').action = '{{ url("settings/roles") }}/' + role.id;
        document.getElementById('roleMethod').value = 'PUT';
        document.getElementById('roleModalLabel').textContent = 'Edit Role';
        document.getElementById('roleName').value = role.name;
        document.getElementById('roleSlugPreview').value = role.slug;

        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
        if (role.permissions && role.permissions.length > 0) {
            role.permissions.forEach(function(p) {
                const cb = document.querySelector('.permission-checkbox[value="' + p + '"]');
                if (cb) cb.checked = true;
            });
        }
        $('#roleModal').modal('show');
    }

    document.getElementById('roleName')?.addEventListener('input', function() {
        const slug = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || '';
        document.getElementById('roleSlugPreview').value = slug;
    });
</script>
@endsection
