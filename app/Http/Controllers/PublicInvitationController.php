<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvitationPublicController extends Controller
{
    public function show(string $slug)
    {
        $invitation = Invitation::with([
            'template',
            'events',
            'galleries',
            'loveStories',
            'wallets',
            'wishes' => function ($query) {
                $query->latest();
            },
        ])->where('slug', $slug)->firstOrFail();

        $isExpired = method_exists($invitation, 'isExpired')
            ? $invitation->isExpired()
            : (!empty($invitation->tayang_berakhir) && Carbon::parse($invitation->tayang_berakhir)->isPast());

        if (!$invitation->is_active || $isExpired) {
            abort(404, 'Undangan belum aktif atau masa tayangnya sudah berakhir.');
        }

        $isDemo = false;
        $templateSlug = strtolower((string) (optional($invitation->template)->slug ?? ''));
        $templateName = strtolower((string) (optional($invitation->template)->nama ?? optional($invitation->template)->judul ?? ''));

        if (($templateSlug === 'royal-ethnic' || str_contains($templateName, 'royal ethnic')) && view()->exists('royal-ethnic')) {
            return view('royal-ethnic', compact('invitation', 'isDemo'));
        }

        if (view()->exists('invitation')) {
            return view('invitation', compact('invitation', 'isDemo'));
        }

        return view('public.invitation', compact('invitation', 'isDemo'));
    }

    public function submitRsvp(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'nama_tamu' => ['required', 'string', 'max:255'],
            'kehadiran' => ['required', 'string', 'max:50'],
            'jumlah_tamu' => ['nullable', 'integer', 'min:1', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        Rsvp::create([
            'invitation_id' => $invitation->id,
            'nama_tamu' => $validated['nama_tamu'],
            'kehadiran' => $validated['kehadiran'],
            'jumlah_tamu' => $validated['jumlah_tamu'] ?? 1,
            'catatan' => $validated['catatan'] ?? null,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Konfirmasi kehadiran (RSVP) Anda berhasil dikirim.']);
        }

        return back()->with('success', 'Konfirmasi kehadiran (RSVP) Anda berhasil dikirim.');
    }

    public function submitWish(Request $request, string $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:255'],
            'ucapan' => ['required', 'string', 'max:1000'],
        ]);

        Wish::create([
            'invitation_id' => $invitation->id,
            'nama_pengirim' => $validated['nama_pengirim'],
            'ucapan' => $validated['ucapan'],
            'is_approved' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Ucapan & doa restu Anda berhasil dikirim.']);
        }

        return back()->with('success', 'Ucapan & doa restu Anda berhasil dikirim.');
    }
}