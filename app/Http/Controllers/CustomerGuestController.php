<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CustomerGuestController extends Controller
{
    public function index(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $guests = $invitation->guests()->latest()->get();
        $rsvps = $invitation->rsvps()->latest()->get();
        $wishes = $invitation->wishes()->latest()->get();

        $rsvpStats = [
            'hadir' => $rsvps->where('status_kehadiran', 'hadir')->sum('jumlah_tamu'),
            'tidak_hadir' => $rsvps->where('status_kehadiran', 'tidak_hadir')->count(),
            'ragu' => $rsvps->where('status_kehadiran', 'ragu')->count(),
        ];

        return view('customer.guests.index', compact('invitation', 'guests', 'rsvps', 'wishes', 'rsvpStats'));
    }

    public function store(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama_tamu' => ['required', 'string', 'max:150'],
            'no_whatsapp' => ['nullable', 'string', 'max:25'],
            'kategori' => ['nullable', 'string', 'max:50'],
        ]);

        $wa = null;
        if (!empty($validated['no_whatsapp'])) {
            $wa = preg_replace('/[^0-9]/', '', $validated['no_whatsapp']);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
        }

        $invitation->guests()->create([
            'nama_tamu' => $validated['nama_tamu'],
            'no_whatsapp' => $wa,
            'kategori' => $validated['kategori'] ?: 'Umum',
            'slug_tamu' => Str::slug($validated['nama_tamu']) . '-' . Str::lower(Str::random(4)),
        ]);

        return back()->with('success', 'Tamu undangan berhasil ditambahkan.');
    }

    public function markSent(Invitation $invitation, Guest $guest)
    {
        abort_if($invitation->user_id !== Auth::id() || $guest->invitation_id !== $invitation->id, 403);

        $guest->update(['sudah_dikirim' => !$guest->sudah_dikirim]);

        return back()->with('success', 'Status pengiriman undangan diperbarui.');
    }

    public function destroy(Invitation $invitation, Guest $guest)
    {
        abort_if($invitation->user_id !== Auth::id() || $guest->invitation_id !== $invitation->id, 403);

        $guest->delete();

        return back()->with('success', 'Data tamu dihapus.');
    }

    public function toggleWish(Invitation $invitation, Wish $wish)
    {
        abort_if($invitation->user_id !== Auth::id() || $wish->invitation_id !== $invitation->id, 403);

        $wish->update(['is_hidden' => !$wish->is_hidden]);

        return back()->with('success', 'Visibilitas ucapan tamu diperbarui.');
    }
}