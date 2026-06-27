<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::withCount('users');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $roles = $query->orderBy('name', 'asc')->paginate(15);

        $availablePermissions = [
            '*' => 'Semua Hak Akses (Super Admin)',
            'master.manage' => 'Mengelola Data Master (Kategori, Produk, Supplier, dll)',
            'purchasing.manage' => 'Mengelola Pembelian (Pesanan, Penerimaan, Retur)',
            'receiving.manage' => 'Penerimaan Barang',
            'stock.manage' => 'Mengelola Stok (Stok, Mutasi, Opname)',
            'stock.approve' => 'Menyetujui Opname Stok',
            'pos.access' => 'Mengakses POS / Kasir',
            'sales.view' => 'Melihat Riwayat Penjualan',
            'promotions.manage' => 'Mengelola Promosi',
            'members.view' => 'Melihat Data Member',
            'members.create' => 'Mendaftarkan Member Baru',
            'expenses.manage' => 'Mengelola Pengeluaran',
            'expenses.approve' => 'Menyetujui Pengeluaran',
            'reports.view' => 'Melihat Laporan',
            'reports.export' => 'Mengekspor Laporan (CSV / Print)',
            'settings.manage' => 'Mengelola Pengaturan (Profil Perusahaan, User, Role)',
            'suppliers.manage' => 'Mengelola Supplier',
            'finances.close' => 'Melakukan Closing Harian',
        ];

        return view('settings.roles.index', compact('roles', 'availablePermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'permissions' => $request->permissions ?? [],
        ];

        $role = Role::create($data);

        app(ActivityLogger::class)->log('created', $role, "Membuat role {$role->name}");

        return redirect()->route('settings.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $oldValues = $role->toArray();

        $role->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'permissions' => $request->permissions ?? [],
        ]);

        app(ActivityLogger::class)->log('updated', $role, "Mengupdate role {$role->name}", $oldValues, $role->toArray());

        return redirect()->route('settings.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Role tidak bisa dihapus karena masih memiliki ' . $role->users()->count() . ' user.');
        }

        app(ActivityLogger::class)->log('deleted', $role, "Menghapus role {$role->name}");
        $role->delete();

        return redirect()->route('settings.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
