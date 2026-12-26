<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Template::latest()->get();
        return view('admin.templates.index', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'thumbnail' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'primary_color' => ['nullable', 'string'],
            'bg_color' => ['nullable', 'string'],
        ]);

        $tpl = Template::create([
            'nama' => $validated['nama'],
            'slug' => Str::slug($validated['nama']) . '-' . Str::random(4),
            'kategori' => $validated['kategori'],
            'thumbnail' => $validated['thumbnail'],
            'deskripsi' => $validated['deskripsi'] ?? '',
            'pengaturan_warna_font' => [
                'primary' => $validated['primary_color'] ?? '#1c1917',
                'bg' => $validated['bg_color'] ?? '#faf8f5',
            ],
            'is_active' => true,
        ]);

        ActivityLog::record('CREATE_TEMPLATE', "Admin menambah template {$tpl->nama}");
        return back()->with('success', 'Template berhasil ditambahkan.');
    }

    public function toggle(Request $request, $id)
    {
        $template = Template::findOrFail($id);
        $template->is_active = ! (bool) $template->is_active;
        $template->save();

        ActivityLog::record('TOGGLE_TEMPLATE', "Admin mengubah status template {$template->nama}");
        return back()->with('success', 'Status template diperbarui.');
    }
}