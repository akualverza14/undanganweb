<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvitationPublicController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $invitation = Invitation::with([
            'template',
            'events',
            'galleries',
            'loveStories',
            'wallets',
            'wishes' => function ($query) {
                $query->where('is_visible', true)->latest();
            },
        ])->where('slug', $slug)->firstOrFail();

        $user = Auth::user();
        $isOwner = $user && (int) $user->id === (int) $invitation->user_id;
        $isAdmin = $user && (strtolower((string) $user->role) === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin()));
        $isExpired = method_exists($invitation, 'isExpired') ? (bool) $invitation->isExpired() : false;

        if (! $isOwner && ! $isAdmin && (! $invitation->is_active || $isExpired)) {
            abort(404, 'Undangan belum aktif atau masa tayangnya sudah berakhir.');
        }

        $isDemo = false;
        $templateSlug = strtolower((string) (optional($invitation->template)->slug ?? ''));
        $templateName = strtolower((string) (optional($invitation->template)->nama ?? optional($invitation->template)->judul ?? ''));

        // Template 2: Budi & Siti (sudah dinamis menerima $invitation)
        if (
            in_array($templateSlug, ['budi-siti', 'undangan-budi-siti'], true)
            || str_contains($templateName, 'budi')
            || str_contains($templateName, 'siti')
        ) {
            if (view()->exists('undangan-budi-siti')) {
                return view('undangan-budi-siti', compact('invitation', 'isDemo'));
            }
        }

        // Template 3: Marlon & Lastiar
        if (
            in_array($templateSlug, ['marlon-lastiar', 'undangan-marlon-lastiar', 'sora-monochrome'], true)
            || str_contains($templateName, 'marlon')
            || str_contains($templateName, 'lastiar')
        ) {
            if (view()->exists('marlon-lastiar')) {
                return view('marlon-lastiar', compact('invitation', 'isDemo'));
            }
        }

        // Template 1: Royal Ethnic (dinamis menggunakan resources/views/invitation.blade.php,
        // sedangkan /royal-ethnic di katalog tetap read-only memakai royal-ethnic.blade.php)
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
            'kehadiran' => ['nullable', 'string', 'max:50'],
            'status_kehadiran' => ['nullable', 'string', 'max:50'],
            'jumlah_tamu' => ['nullable', 'integer', 'min:1', 'max:20'],
            'jumlah_orang' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $rawStatus = strtolower(trim((string) ($validated['status_kehadiran'] ?? $validated['kehadiran'] ?? 'hadir')));
        $status = match (true) {
            str_contains($rawStatus, 'tidak') => 'tidak_hadir',
            str_contains($rawStatus, 'ragu') || str_contains($rawStatus, 'belum') => 'ragu',
            default => 'hadir',
        };

        Rsvp::create([
            'invitation_id' => $invitation->id,
            'nama_tamu' => $validated['nama_tamu'],
            'status_kehadiran' => $status,
            'jumlah_orang' => $validated['jumlah_orang'] ?? $validated['jumlah_tamu'] ?? 1,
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
            'nama_pengirim' => ['nullable', 'string', 'max:255'],
            'nama' => ['nullable', 'string', 'max:255'],
            'ucapan' => ['nullable', 'string', 'max:1000'],
            'pesan' => ['nullable', 'string', 'max:1000'],
        ]);

        $nama = trim((string) ($validated['nama'] ?? $validated['nama_pengirim'] ?? 'Tamu Undangan'));
        $pesan = trim((string) ($validated['pesan'] ?? $validated['ucapan'] ?? ''));

        if ($pesan === '') {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Ucapan tidak boleh kosong.'], 422);
            }
            return back()->withErrors(['ucapan' => 'Ucapan tidak boleh kosong.']);
        }

        Wish::create([
            'invitation_id' => $invitation->id,
            'nama' => $nama,
            'pesan' => $pesan,
            'is_visible' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Ucapan & doa restu Anda berhasil dikirim.']);
        }

        return back()->with('success', 'Ucapan & doa restu Anda berhasil dikirim.');
    }
}
