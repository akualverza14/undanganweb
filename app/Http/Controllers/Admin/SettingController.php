<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $adminWa = Setting::getValue('admin_whatsapp', '6281234567890');
        return view('admin.settings.index', compact('adminWa'));
    }

    public function update(Request $request)
    {
        $request->validate(['admin_whatsapp' => ['required', 'regex:/^62[0-9]{8,13}$/']]);
        Setting::updateOrCreate(['key' => 'admin_whatsapp'], ['value' => $request->admin_whatsapp]);
        ActivityLog::record('UPDATE_SETTING', 'Admin memperbarui nomor WhatsApp Admin.');
        return back()->with('success', 'Pengaturan WhatsApp Admin berhasil disimpan.');
    }
}