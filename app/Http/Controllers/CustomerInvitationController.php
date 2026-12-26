<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DigitalWallet;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\LoveStory;
use App\Models\QuotaHistory;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerInvitationController extends Controller
{
    public function index()
    {
        $invitations = Invitation::with('template')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.invitations.index', compact('invitations'));
    }

    public function create()
    {
        if (Auth::user()->kuota < 1) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Saldo kuota Anda 0. Silakan request kuota terlebih dahulu.');
        }

        $templates = Template::where('is_active', true)->get();
        return view('customer.invitations.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->kuota < 1) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Saldo kuota Anda tidak mencukupi.');
        }

        $validated = $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'judul_undangan' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:invitations,slug'],
            'nama_pria' => ['required', 'string', 'max:255'],
            'nama_panggilan_pria' => ['nullable', 'string', 'max:100'],
            'ortu_pria' => ['nullable', 'string', 'max:255'],
            'nama_wanita' => ['required', 'string', 'max:255'],
            'nama_panggilan_wanita' => ['nullable', 'string', 'max:100'],
            'ortu_wanita' => ['nullable', 'string', 'max:255'],
        ], [
            'slug.unique' => 'Link URL undangan ini sudah dipakai orang lain, silakan gunakan nama link lain.',
            'slug.alpha_dash' => 'Link URL hanya boleh berisi huruf, angka, dan tanda hubung (-).',
        ]);

        $invitation = DB::transaction(function () use ($user, $validated, $request) {
            // 1. Potong 1 kuota customer
            $user->decrement('kuota', 1);

            // 2. Buat undangan dengan masa aktif otomatis 4 bulan
            $inv = Invitation::create([
                'user_id' => $user->id,
                'template_id' => $validated['template_id'],
                'slug' => Str::lower($validated['slug']),
                'judul_undangan' => $validated['judul_undangan'],
                'nama_pria' => $validated['nama_pria'],
                'nama_panggilan_pria' => $validated['nama_panggilan_pria'],
                'ortu_pria' => $validated['ortu_pria'],
                'nama_wanita' => $validated['nama_wanita'],
                'nama_panggilan_wanita' => $validated['nama_panggilan_wanita'],
                'ortu_wanita' => $validated['ortu_wanita'],
                'kata_pengantar' => 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan acara pernikahan kami.',
                'expired_at' => now()->addMonths(4),
                'status' => 'aktif',
            ]);

            // 3. Catat pemakaian kuota
            QuotaHistory::create([
                'user_id' => $user->id,
                'jenis' => 'pakai',
                'jumlah' => 1,
                'keterangan' => "Pembuatan undangan: {$inv->judul_undangan}",
            ]);

            // 4. Catat log aktivitas
            ActivityLog::create([
                'user_id' => $user->id,
                'aksi' => 'Buat Undangan',
                'deskripsi' => "Membuat undangan baru ({$inv->slug}) dan memakai 1 kuota.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $inv;
        });

        return redirect()->route('customer.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat! Kuota terpakai 1. Silakan lengkapi detail acara, galeri, dan amplop digital.');
    }

    public function edit(Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $invitation->load(['events', 'galleries', 'loveStories', 'digitalWallets', 'template']);
        $templates = Template::where('is_active', true)->get();

        return view('customer.invitations.edit', compact('invitation', 'templates'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'judul_undangan' => ['required', 'string', 'max:255'],
            'nama_pria' => ['required', 'string', 'max:255'],
            'nama_panggilan_pria' => ['nullable', 'string', 'max:100'],
            'ortu_pria' => ['nullable', 'string', 'max:255'],
            'nama_wanita' => ['required', 'string', 'max:255'],
            'nama_panggilan_wanita' => ['nullable', 'string', 'max:100'],
            'ortu_wanita' => ['nullable', 'string', 'max:255'],
            'kata_pengantar' => ['nullable', 'string'],
            'kutipan_ayat' => ['nullable', 'string'],
            'foto_cover' => ['nullable', 'image', 'max:2048'],
            'foto_pria' => ['nullable', 'image', 'max:2048'],
            'foto_wanita' => ['nullable', 'image', 'max:2048'],
        ]);

        foreach (['foto_cover', 'foto_pria', 'foto_wanita'] as $field) {
            if ($request->hasFile($field)) {
                if ($invitation->$field) {
                    Storage::disk('public')->delete($invitation->$field);
                }
                $validated[$field] = $request->file($field)->store('invitations', 'public');
            }
        }

        $invitation->update($validated);

        return back()->with('success', 'Data utama undangan berhasil disimpan.');
    }

    // --- KELOLA ACARA ---
    public function storeEvent(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama_acara' => ['required', 'string', 'max:100'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_mulai' => ['required', 'string', 'max:20'],
            'waktu_selesai' => ['nullable', 'string', 'max:20'],
            'zona_waktu' => ['required', 'string', 'max:10'],
            'nama_tempat' => ['required', 'string', 'max:255'],
            'alamat_lengkap' => ['required', 'string'],
            'link_gmaps' => ['nullable', 'url'],
        ]);

        $invitation->events()->create($validated);

        return back()->with('success', 'Jadwal acara berhasil ditambahkan.');
    }

    public function destroyEvent(Invitation $invitation, InvitationEvent $event)
    {
        abort_if($invitation->user_id !== Auth::id() || $event->invitation_id !== $invitation->id, 403);
        $event->delete();
        return back()->with('success', 'Jadwal acara dihapus.');
    }

    // --- KELOLA GALERI FOTO ---
    public function storeGallery(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $request->validate([
            'file_foto' => ['required', 'image', 'max:3072'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('file_foto')->store('galleries', 'public');

        $invitation->galleries()->create([
            'file_foto' => $path,
            'caption' => $request->caption,
            'urutan' => $invitation->galleries()->count() + 1,
        ]);

        return back()->with('success', 'Foto galeri berhasil diunggah.');
    }

    public function destroyGallery(Invitation $invitation, InvitationGallery $gallery)
    {
        abort_if($invitation->user_id !== Auth::id() || $gallery->invitation_id !== $invitation->id, 403);
        Storage::disk('public')->delete($gallery->file_foto);
        $gallery->delete();
        return back()->with('success', 'Foto galeri dihapus.');
    }

    // --- KELOLA LOVE STORY ---
    public function storeStory(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'tahun_momen' => ['required', 'string', 'max:50'],
            'judul_cerita' => ['required', 'string', 'max:150'],
            'isi_cerita' => ['required', 'string'],
        ]);

        $validated['urutan'] = $invitation->loveStories()->count() + 1;
        $invitation->loveStories()->create($validated);

        return back()->with('success', 'Kisah cinta berhasil ditambahkan.');
    }

    public function destroyStory(Invitation $invitation, LoveStory $story)
    {
        abort_if($invitation->user_id !== Auth::id() || $story->invitation_id !== $invitation->id, 403);
        $story->delete();
        return back()->with('success', 'Kisah cinta dihapus.');
    }

    // --- KELOLA AMPLOP DIGITAL ---
    public function storeWallet(Request $request, Invitation $invitation)
    {
        abort_if($invitation->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama_bank_ewallet' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:150'],
        ]);

        $invitation->digitalWallets()->create($validated);

        return back()->with('success', 'Rekening / E-Wallet amplop digital ditambahkan.');
    }

    public function destroyWallet(Invitation $invitation, DigitalWallet $wallet)
    {
        abort_if($invitation->user_id !== Auth::id() || $wallet->invitation_id !== $invitation->id, 403);
        $wallet->delete();
        return back()->with('success', 'Rekening amplop digital dihapus.');
    }
}