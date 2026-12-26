<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Support\Facades\Auth;

class RecapController extends Controller
{
    public function index($invitation = null)
    {
        $invitations = Invitation::where('user_id', Auth::id())->latest()->get();
        $selected = $invitation === null
            ? $invitations->first()
            : $invitations->first(fn ($i) => (string) $i->id === (string) $invitation || $i->slug === $invitation);

        if (! $selected) {
            return redirect()->route('customer.dashboard')->with('error', 'Data undangan tidak ditemukan.');
        }

        $rsvps = $selected->rsvps()->latest()->latest('id')->get();

        return view('customer.recap.index', [
            'invitations' => $invitations,
            'invitation' => $selected,
            'rsvps' => $rsvps,
            'wishes' => $selected->wishes()->latest()->latest('id')->get(),
            'summary' => [
                'hadir' => $rsvps->where('status_kehadiran', 'hadir')->sum('jumlah_orang'),
                'tidak_hadir' => $rsvps->where('status_kehadiran', 'tidak_hadir')->count(),
                'ragu' => $rsvps->where('status_kehadiran', 'ragu')->count(),
            ],
        ]);
    }

    public function csv($invitation)
    {
        $model = Invitation::where('user_id', Auth::id())
            ->where(fn ($q) => $q->where('id', $invitation)->orWhere('slug', $invitation))
            ->firstOrFail();

        return response()->streamDownload(function () use ($model) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            // cegah isian tamu dibaca sebagai rumus Excel
            $aman = fn ($t) => preg_match('/^[=+\-@]/', (string) $t) ? "'" . $t : (string) $t;

            fputcsv($out, ['Jenis', 'Nama', 'Kehadiran / Ucapan', 'Jumlah', 'Waktu'], ',', '"', '');
            foreach ($model->rsvps()->latest()->get() as $r) {
                fputcsv($out, ['RSVP', $aman($r->nama_tamu), $r->status_kehadiran, $r->jumlah_orang, $r->created_at], ',', '"', '');
            }
            foreach ($model->wishes()->latest()->get() as $w) {
                fputcsv($out, ['Ucapan', $aman($w->nama), $aman($w->pesan), '', $w->created_at], ',', '"', '');
            }
            fclose($out);
        }, "rekap-{$model->slug}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function toggleWish(Wish $wish)
    {
        abort_unless((int) $wish->invitation->user_id === (int) Auth::id(), 403);
        $wish->update(['is_visible' => ! $wish->is_visible]);

        return back();
    }
}
