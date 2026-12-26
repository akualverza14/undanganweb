<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Catalog;
use App\Models\Invitation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $activeCatalogCount = class_exists(Catalog::class)
            ? Catalog::where('is_active', true)->count()
            : 0;

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_invitations' => Invitation::where('is_active', true)->count(),
            'total_templates' => $activeCatalogCount,
            'active_templates' => $activeCatalogCount,
        ];

        $recentLogs = ActivityLog::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }
}