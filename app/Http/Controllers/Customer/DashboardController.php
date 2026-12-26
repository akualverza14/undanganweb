<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $invitations = $user->invitations()
            ->with([
                'template',
                'orders' => fn ($q) => $q->latest(),
            ])
            ->latest()
            ->get();

        $quotaHistories = $user->quotaHistories()->latest()->get();
        $adminWa = Setting::getValue('admin_whatsapp', '6281234567890');

        $pesanWa = urlencode("Halo Admin ENAI Invitation, saya ingin bantuan terkait undangan digital.\n\nNama: {$user->name}\nEmail: {$user->email}");
        $linkRequestWa = "https://wa.me/{$adminWa}?text={$pesanWa}";

        return view('customer.dashboard', compact('user', 'invitations', 'quotaHistories', 'linkRequestWa'));
    }
}
