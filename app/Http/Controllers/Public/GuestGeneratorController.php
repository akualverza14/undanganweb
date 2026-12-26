<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestGeneratorController extends Controller
{
    public function show(string $slug, string $token)
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('guest_token', $token)
            ->where('guest_token_active', true)
            ->firstOrFail();

        $guests = $invitation->guests()->latest()->get();
        return view('public.guest-generator', compact('invitation', 'guests', 'token'));
    }

    public function store(Request $request, string $slug, string $token)
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('guest_token', $token)
            ->where('guest_token_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $invitation->guests()->create([
            'nama' => $validated['nama'],
            'no_hp' => $validated['no_hp'] ?? null,
            'kode_unik' => Str::random(10),
        ]);

        return back()->with('success', 'Nama tamu berhasil ditambahkan & link undangan siap dibagikan!');
    }
}