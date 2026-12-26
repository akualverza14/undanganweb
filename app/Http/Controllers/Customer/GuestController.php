<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $guests = $invitation->guests()->with(['rsvp', 'wish'])->latest()->get();
        return view('customer.guests.index', compact('invitation', 'guests'));
    }

    public function store(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $invitation->guests()->create([
            'nama' => $validated['nama'],
            'no_hp' => $validated['no_hp'] ?? null,
            'kode_unik' => Str::random(10),
        ]);

        return back()->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function import(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $request->validate(['file_csv' => ['required', 'file', 'mimes:csv,txt']]);

        $rows = array_map('str_getcsv', file($request->file('file_csv')->getRealPath()));
        $count = 0;

        foreach ($rows as $index => $row) {
            if ($index === 0 && strtolower(trim($row[0] ?? '')) === 'nama') continue;
            $nama = trim($row[0] ?? '');
            $noHp = trim($row[1] ?? '');
            if ($nama !== '') {
                $invitation->guests()->create([
                    'nama' => $nama,
                    'no_hp' => $noHp ?: null,
                    'kode_unik' => Str::random(10),
                ]);
                $count++;
            }
        }

        return back()->with('success', "{$count} tamu berhasil diimpor.");
    }

    public function toggleSent(Guest $guest)
    {
        abort_if($guest->invitation->user_id !== Auth::id(), 403);
        $guest->update(['status_kirim' => !$guest->status_kirim]);
        return back()->with('success', 'Status kirim diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        abort_if($guest->invitation->user_id !== Auth::id(), 403);
        $guest->delete();
        return back()->with('success', 'Data tamu dihapus.');
    }

    public function regenerateToken(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);
        $invitation->update(['guest_token' => Str::random(40)]);
        return back()->with('success', 'Link Generate Tamu tanpa login berhasil diperbarui.');
    }
}