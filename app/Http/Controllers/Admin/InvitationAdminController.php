<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InvitationAdminController extends Controller
{
    public function index()
    {
        $invitations = Invitation::with([
            'user',
            'template',
            'orders' => fn ($q) => $q->latest(),
        ])->latest()->get();

        return view('admin.invitations.index', compact('invitations'));
    }

    public function approve(Invitation $invitation)
    {
        $now = Carbon::now();

        DB::transaction(function () use ($invitation, $now) {
            $invitation->update([
                'is_active' => true,
                'tayang_mulai' => $now,
                'tayang_berakhir' => $now->copy()->addMonths(4),
            ]);

            Order::where('invitation_id', $invitation->id)
                ->where('status', 'pending')
                ->latest()
                ->first()
                ?->update([
                    'status' => 'approved',
                    'approved_at' => $now,
                ]);
        });

        ActivityLog::record('APPROVE_INVITATION', "Admin menyetujui dan mengaktifkan undangan /{$invitation->slug}");

        return back()->with('success', "Undangan /{$invitation->slug} berhasil diaktifkan selama 4 bulan.");
    }

    public function extend(Invitation $invitation)
    {
        $baseDate = $invitation->isExpired() ? Carbon::now() : $invitation->tayang_berakhir;
        $invitation->update(['tayang_berakhir' => $baseDate->copy()->addMonths(4)]);

        ActivityLog::record('EXTEND_INVITATION', "Admin memperpanjang masa tayang /{$invitation->slug} selama 4 bulan.");
        return back()->with('success', 'Masa tayang undangan diperpanjang 4 bulan.');
    }

    public function destroy(Invitation $invitation)
    {
        $slug = $invitation->slug;
        $invitation->delete();
        ActivityLog::record('DELETE_INVITATION', "Admin menghapus undangan /{$slug}");
        return back()->with('success', 'Undangan berhasil dihapus.');
    }
}