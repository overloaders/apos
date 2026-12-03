<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Traits\ExcelExportable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\ActivityLogger;

class BrandController extends Controller
{
    use ExcelExportable;
    public function index(Request $request)
    {
        $query = Brand::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $brands = $query->withCount('products')->orderBy('name', 'asc')->paginate(15);

        return view('master.brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name' . ($request->id ? ',' . $request->id : ''),
            'description' => 'nullable|string',
        ]);

        $data = $request->only('name', 'description');
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->filled('id')) {
            $brand = Brand::findOrFail($request->id);
            $oldValues = $brand->toArray();
            $brand->update($data);
            $newValues = $brand->fresh()->toArray();
            app(ActivityLogger::class)->log('updated', $brand, 'Mengupdate merek ' . $brand->name, $oldValues, $newValues);
        } else {
            $brand = Brand::create($data);
            app(ActivityLogger::class)->log('created', $brand, 'Membuat merek ' . $brand->name);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Merek berhasil disimpan.',
                'brand' => [
                    'id' => $brand->id,
                    'name' => $brand->name,
                ]
            ]);
        }

        return redirect()->route('master.brands.index')
            ->with('success', 'Merek berhasil disimpan.');
    }

    public function exportExcel(Request $request)
    {
        $query = Brand::withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $query->orderBy('name', 'asc')->orderBy('id');

        return $this->exportFromQuery($query,
            ['Nama Merek', 'Deskripsi', 'Jumlah Produk', 'Status'],
            'export_merek_' . now()->format('Ymd_His'),
            fn($b) => [
                $b->name,
                $b->description ?? '-',
                $b->products_count ?? 0,
                $b->is_active ? 'Aktif' : 'Nonaktif',
            ]
        );
    }

    public function destroy(Brand $brand)
    {
        if ($brand->products()->count() > 0) {
            return back()->with('error', 'Merek tidak bisa dihapus karena masih digunakan oleh produk.');
        }

        app(ActivityLogger::class)->log('deleted', $brand, 'Menghapus merek ' . $brand->name);
        $brand->delete();

        return redirect()->route('master.brands.index')
            ->with('success', 'Merek berhasil dihapus.');
    }
}
