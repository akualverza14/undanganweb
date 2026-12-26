<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Support\Facades\Auth;

class RecapController extends Controller
{
    public function index(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $rsvps = $invitation->rsvps()->latest()->get();
        $wishes = $invitation->wishes()->latest()->get();

        $summary = [
            'hadir' => $rsvps->where('status_kehadiran', 'hadir')->sum('jumlah_orang'),
            'tidak_hadir' => $rsvps->where('status_kehadiran', 'tidak_hadir')->count(),
            'ragu' => $rsvps->where('status_kehadiran', 'ragu')->count(),
        ];

        return view('customer.recap.index', compact('invitation', 'rsvps', 'wishes', 'summary'));
    }

    public function toggleWish(Wish $wish)
    {
        abort_if($wish->invitation->user_id !== Auth::id(), 403);
        $wish->update(['is_visible' => !$wish->is_visible]);
        return back()->with('success', 'Visibilitas ucapan diperbarui.');
    }

    public function exportCsv(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $filename = "rekap-tamu-{$invitation->slug}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($invitation) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama Tamu', 'Status Kehadiran', 'Jumlah Orang', 'Waktu Konfirmasi']);

            foreach ($invitation->rsvps as $rsvp) {
                fputcsv($file, [
                    $rsvp->nama_tamu,
                    strtoupper($rsvp->status_kehadiran),
                    $rsvp->jumlah_orang,
                    $rsvp->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}