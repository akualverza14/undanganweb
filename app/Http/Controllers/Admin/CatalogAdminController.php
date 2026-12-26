<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Catalog;
use App\Models\Template;
use Illuminate\Http\Request;

class CatalogAdminController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::with('template')->orderBy('urutan')->get();
        $templates = Template::where('is_active', true)->get();
        return view('admin.catalogs.index', compact('catalogs', 'templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'gambar' => ['required', 'string'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        $cat = Catalog::create($validated + ['is_active' => true]);
        ActivityLog::record('CREATE_CATALOG', "Admin menambah item katalog {$cat->judul}");
        return back()->with('success', 'Item katalog berhasil ditambahkan.');
    }

    public function destroy(Catalog $catalog)
    {
        $catalog->delete();
        return back()->with('success', 'Item katalog dihapus.');
    }
}