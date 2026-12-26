<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Setting;
use App\Models\Template;

class CatalogController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::with('template')
            ->where('is_active', true)
            ->whereHas('template', fn($q) => $q->where('is_active', true))
            ->orderBy('urutan')
            ->get();

        $adminWa = Setting::getValue('admin_whatsapp', '6281234567890');

        return view('welcome', compact('catalogs', 'adminWa'));
    }

    public function demo($slug)
    {
        $template = Template::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.demo', compact('template'));
    }
}