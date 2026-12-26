<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Template;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function create()
    {
        $templates = Template::where('is_active', true)->orderBy('id')->get();
        if ($templates->isEmpty()) {
            $templates = Template::orderBy('id')->get();
        }

        return view('customer.invitations.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'template_id' => ['required', 'integer', 'exists:templates,id'],
            'panggilan_pria' => ['nullable', 'string', 'max:120'],
            'panggilan_wanita' => ['nullable', 'string', 'max:120'],
            'nama_lengkap_pria' => ['nullable', 'string', 'max:150'],
            'nama_lengkap_wanita' => ['nullable', 'string', 'max:150'],
            'nama_pria' => ['nullable', 'string', 'max:150'],
            'nama_wanita' => ['nullable', 'string', 'max:150'],
            'nama_panggilan_pria' => ['nullable', 'string', 'max:120'],
            'nama_panggilan_wanita' => ['nullable', 'string', 'max:120'],
            'ortu_pria' => ['nullable', 'string', 'max:255'],
            'ortu_wanita' => ['nullable', 'string', 'max:255'],
            'akad_tanggal' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2100-12-31'],
            'akad_jam' => ['nullable', 'string', 'max:100'],
            'akad_alamat' => ['nullable', 'string', 'max:500'],
            'akad_maps' => ['nullable', 'string', 'max:500'],
            'resepsi_tanggal' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2100-12-31'],
            'resepsi_jam' => ['nullable', 'string', 'max:100'],
            'resepsi_alamat' => ['nullable', 'string', 'max:500'],
            'resepsi_maps' => ['nullable', 'string', 'max:500'],
            'tanggal_akad' => ['nullable', 'date'],
            'tanggal_resepsi' => ['nullable', 'date'],
            'lokasi_akad' => ['nullable', 'string', 'max:500'],
            'lokasi_resepsi' => ['nullable', 'string', 'max:500'],
            'link_musik' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_pria' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_wanita' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'galleries' => ['nullable', 'array', 'max:10'],
            'galleries.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'delete_gallery_ids' => ['nullable', 'array'],
            'delete_gallery_ids.*' => ['integer'],
            'events' => ['nullable', 'array'],
            'love_stories' => ['nullable', 'array'],
            'love_stories_present' => ['nullable'],
            'wallets' => ['nullable', 'array'],
            'wallets_present' => ['nullable'],
        ], [
            'galleries.max' => 'Maksimal upload galeri adalah 10 foto.',
        ]);

        $template = Template::findOrFail((int) $validated['template_id']);

        [$invitation, $judul] = DB::transaction(function () use ($request, $validated, $user, $template) {
            $now = Carbon::now();

            $panggilanPria = trim((string) ($validated['panggilan_pria'] ?? $validated['nama_panggilan_pria'] ?? ''));
            $panggilanWanita = trim((string) ($validated['panggilan_wanita'] ?? $validated['nama_panggilan_wanita'] ?? ''));

            if ($panggilanPria === '' && $panggilanWanita === '') {
                $parts = preg_split('/\s*(?:&|dan|and)\s*/i', (string) $template->nama);
                $panggilanPria = trim((string) ($parts[0] ?? 'Pria'));
                $panggilanWanita = trim((string) ($parts[1] ?? 'Wanita'));
            }

            $slug = $this->generateUniqueSlug($panggilanPria, $panggilanWanita);

            $thumbFile = $request->file('thumbnail') ?? $request->file('foto_cover');
            $thumbnailPath = $this->storeUploadSafely(
                $thumbFile,
                'invitations/thumbnails',
                $template->thumbnail ?: 'invitations/thumbnails/default-thumbnail.jpg'
            );

            $fotoPriaPath = $request->hasFile('foto_pria')
                ? $this->storeUploadSafely($request->file('foto_pria'), 'invitations/couples', null)
                : null;

            $fotoWanitaPath = $request->hasFile('foto_wanita')
                ? $this->storeUploadSafely($request->file('foto_wanita'), 'invitations/couples', null)
                : null;

            $namaLengkapPria = trim((string) ($validated['nama_lengkap_pria'] ?? $validated['nama_pria'] ?? ''));
            if ($namaLengkapPria === '') {
                $namaLengkapPria = $panggilanPria !== '' ? $panggilanPria : '-';
            }

            $namaLengkapWanita = trim((string) ($validated['nama_lengkap_wanita'] ?? $validated['nama_wanita'] ?? ''));
            if ($namaLengkapWanita === '') {
                $namaLengkapWanita = $panggilanWanita !== '' ? $panggilanWanita : '-';
            }

            $judul = trim($panggilanPria . ' & ' . $panggilanWanita, ' &');
            if ($judul === '') {
                $judul = $template->nama;
            }

            $payload = [
                'user_id' => $user->id,
                'created_by' => $user->id,
                'template_id' => $template->id,
                'slug' => $slug,
                'panggilan_pria' => $panggilanPria !== '' ? $panggilanPria : '-',
                'panggilan_wanita' => $panggilanWanita !== '' ? $panggilanWanita : '-',
                'nama_lengkap_pria' => $namaLengkapPria,
                'nama_lengkap_wanita' => $namaLengkapWanita,
                'ortu_pria' => $validated['ortu_pria'] ?? '-',
                'ortu_wanita' => $validated['ortu_wanita'] ?? '-',
                'link_musik' => $validated['link_musik'] ?? null,
                'thumbnail' => $thumbnailPath,
                'foto_pria' => $fotoPriaPath,
                'foto_wanita' => $fotoWanitaPath,
                'tayang_mulai' => $now,
                'tayang_berakhir' => $now->copy()->addMonths(4),
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            foreach (Schema::getColumns('invitations') as $col) {
                $name = $col['name'];
                $isNullable = (bool) ($col['nullable'] ?? false);
                $hasDefault = ($col['default'] ?? null) !== null;
                $isAutoInc = (bool) ($col['auto_increment'] ?? false);

                if ($isAutoInc || $isNullable || $hasDefault || array_key_exists($name, $payload)) {
                    continue;
                }

                $type = strtolower((string) ($col['type_name'] ?? $col['type'] ?? ''));
                if (str_contains($type, 'int') || $type === 'bool' || $type === 'boolean') {
                    $payload[$name] = 0;
                } elseif (str_contains($type, 'datetime') || $type === 'timestamp') {
                    $payload[$name] = $now;
                } elseif ($type === 'date') {
                    $payload[$name] = $now->toDateString();
                } else {
                    $payload[$name] = '-';
                }
            }

            $invitation = Invitation::create($payload);

            $this->syncInvitationRelations($request, $invitation, $validated);

            // Buat order pending awal agar langsung terhubung ke halaman checkout & admin
            $basePrice = (int) ($template->harga ?? 129000);
            if ($basePrice <= 0) {
                $basePrice = 129000;
            }
            $uniqueCode = random_int(100, 999);
            $this->createPendingOrder($invitation, $template, $basePrice, $uniqueCode);

            return [$invitation, $judul];
        });

        return redirect()
            ->route('customer.invitations.checkout', $invitation->id)
            ->with('success', 'Draft undangan "' . $judul . '" berhasil dibuat. Silakan upload bukti pembayaran agar segera di-ACC Admin.');
    }

    public function edit(Invitation $invitation)
    {
        abort_if((int) $invitation->user_id !== (int) Auth::id(), 403);

        $invitation->loadMissing(['template', 'events', 'loveStories', 'galleries', 'wallets']);
        $templates = Template::where('is_active', true)->orderBy('id')->get();
        if ($templates->isEmpty()) {
            $templates = Template::orderBy('id')->get();
        }

        return view('customer.invitations.edit', compact('invitation', 'templates'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        abort_if((int) $invitation->user_id !== (int) Auth::id(), 403);

        $validated = $request->validate([
            'template_id' => ['required', 'integer', 'exists:templates,id'],
            'panggilan_pria' => ['nullable', 'string', 'max:120'],
            'panggilan_wanita' => ['nullable', 'string', 'max:120'],
            'nama_lengkap_pria' => ['nullable', 'string', 'max:150'],
            'nama_lengkap_wanita' => ['nullable', 'string', 'max:150'],
            'nama_pria' => ['nullable', 'string', 'max:150'],
            'nama_wanita' => ['nullable', 'string', 'max:150'],
            'nama_panggilan_pria' => ['nullable', 'string', 'max:120'],
            'nama_panggilan_wanita' => ['nullable', 'string', 'max:120'],
            'ortu_pria' => ['nullable', 'string', 'max:255'],
            'ortu_wanita' => ['nullable', 'string', 'max:255'],
            'akad_tanggal' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2100-12-31'],
            'akad_jam' => ['nullable', 'string', 'max:100'],
            'akad_alamat' => ['nullable', 'string', 'max:500'],
            'akad_maps' => ['nullable', 'string', 'max:500'],
            'resepsi_tanggal' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2100-12-31'],
            'resepsi_jam' => ['nullable', 'string', 'max:100'],
            'resepsi_alamat' => ['nullable', 'string', 'max:500'],
            'resepsi_maps' => ['nullable', 'string', 'max:500'],
            'tanggal_akad' => ['nullable', 'date'],
            'tanggal_resepsi' => ['nullable', 'date'],
            'lokasi_akad' => ['nullable', 'string', 'max:500'],
            'lokasi_resepsi' => ['nullable', 'string', 'max:500'],
            'link_musik' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_pria' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_wanita' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'galleries' => ['nullable', 'array', 'max:10'],
            'galleries.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'delete_gallery_ids' => ['nullable', 'array'],
            'delete_gallery_ids.*' => ['integer'],
            'events' => ['nullable', 'array'],
            'love_stories' => ['nullable', 'array'],
            'love_stories_present' => ['nullable'],
            'wallets' => ['nullable', 'array'],
            'wallets_present' => ['nullable'],
        ], [
            'galleries.max' => 'Maksimal upload galeri adalah 10 foto.',
        ]);

        $template = Template::findOrFail((int) $validated['template_id']);

        $judul = DB::transaction(function () use ($request, $validated, $invitation, $template) {
            $panggilanPria = trim((string) (
                $validated['panggilan_pria']
                ?? $validated['nama_panggilan_pria']
                ?? $invitation->panggilan_pria
                ?? ''
            ));
            $panggilanWanita = trim((string) (
                $validated['panggilan_wanita']
                ?? $validated['nama_panggilan_wanita']
                ?? $invitation->panggilan_wanita
                ?? ''
            ));

            $namaLengkapPria = trim((string) (
                $validated['nama_lengkap_pria']
                ?? $validated['nama_pria']
                ?? $invitation->nama_lengkap_pria
                ?? $panggilanPria
            ));
            $namaLengkapWanita = trim((string) (
                $validated['nama_lengkap_wanita']
                ?? $validated['nama_wanita']
                ?? $invitation->nama_lengkap_wanita
                ?? $panggilanWanita
            ));

            $updateData = [
                'template_id' => $template->id,
                'panggilan_pria' => $panggilanPria !== '' ? $panggilanPria : '-',
                'panggilan_wanita' => $panggilanWanita !== '' ? $panggilanWanita : '-',
                'nama_lengkap_pria' => $namaLengkapPria !== '' ? $namaLengkapPria : '-',
                'nama_lengkap_wanita' => $namaLengkapWanita !== '' ? $namaLengkapWanita : '-',
                'ortu_pria' => $validated['ortu_pria'] ?? $invitation->ortu_pria,
                'ortu_wanita' => $validated['ortu_wanita'] ?? $invitation->ortu_wanita,
                'link_musik' => array_key_exists('link_musik', $validated) ? $validated['link_musik'] : $invitation->link_musik,
            ];

            $thumbFile = $request->file('thumbnail') ?? $request->file('foto_cover');
            if ($thumbFile) {
                $updateData['thumbnail'] = $this->storeUploadSafely($thumbFile, 'invitations/thumbnails', $invitation->thumbnail);
            }
            if ($request->hasFile('foto_pria')) {
                $updateData['foto_pria'] = $this->storeUploadSafely($request->file('foto_pria'), 'invitations/couples', $invitation->foto_pria);
            }
            if ($request->hasFile('foto_wanita')) {
                $updateData['foto_wanita'] = $this->storeUploadSafely($request->file('foto_wanita'), 'invitations/couples', $invitation->foto_wanita);
            }

            $invitation->update($updateData);

            $this->syncInvitationRelations($request, $invitation, $validated);

            return trim($panggilanPria . ' & ' . $panggilanWanita, ' &') ?: $template->nama;
        });

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Undangan "' . $judul . '" berhasil diperbarui.');
    }

    protected function syncInvitationRelations(Request $request, Invitation $invitation, array $validated): void
    {
        // 1. Sinkronkan Acara (Akad & Resepsi) sesuai kolom migration invitation_events:
        //    jenis (akad|resepsi), tanggal, jam, alamat, link_maps
        $akadTanggal = $validated['akad_tanggal'] ?? $validated['tanggal_akad'] ?? null;
        $akadJam = $validated['akad_jam'] ?? null;
        $akadAlamat = $validated['akad_alamat'] ?? $validated['lokasi_akad'] ?? null;
        $akadMaps = $validated['akad_maps'] ?? null;

        $resepsiTanggal = $validated['resepsi_tanggal'] ?? $validated['tanggal_resepsi'] ?? null;
        $resepsiJam = $validated['resepsi_jam'] ?? null;
        $resepsiAlamat = $validated['resepsi_alamat'] ?? $validated['lokasi_resepsi'] ?? null;
        $resepsiMaps = $validated['resepsi_maps'] ?? null;

        if ($akadTanggal || $akadJam || $akadAlamat) {
            $invitation->events()->updateOrCreate(
                ['jenis' => 'akad'],
                [
                    'tanggal' => $akadTanggal ?: Carbon::now()->toDateString(),
                    'jam' => $akadJam ?: '08.00 - 10.00 WIB',
                    'alamat' => $akadAlamat ?: '-',
                    'link_maps' => $akadMaps ?: ('https://maps.google.com/?q=' . urlencode($akadAlamat ?: '')),
                ]
            );
        }

        if ($resepsiTanggal || $resepsiJam || $resepsiAlamat) {
            $invitation->events()->updateOrCreate(
                ['jenis' => 'resepsi'],
                [
                    'tanggal' => $resepsiTanggal ?: ($akadTanggal ?: Carbon::now()->toDateString()),
                    'jam' => $resepsiJam ?: '11.00 - 14.00 WIB',
                    'alamat' => $resepsiAlamat ?: ($akadAlamat ?: '-'),
                    'link_maps' => $resepsiMaps ?: ('https://maps.google.com/?q=' . urlencode($resepsiAlamat ?: $akadAlamat ?: '')),
                ]
            );
        }

        // 2. Kisah Cinta sesuai kolom migration love_stories: judul, periode, isi, urutan
        if ($request->boolean('love_stories_present') || array_key_exists('love_stories', $validated)) {
            $rows = [];
            $urutan = 1;
            foreach (($validated['love_stories'] ?? []) as $story) {
                if (! is_array($story)) {
                    continue;
                }
                $judul = trim((string) ($story['judul'] ?? ''));
                $periode = trim((string) ($story['periode'] ?? $story['lokasi_tahun'] ?? ''));
                $isi = trim((string) ($story['isi'] ?? $story['deskripsi'] ?? ''));
                if ($judul === '' && $periode === '' && $isi === '') {
                    continue;
                }
                $rows[] = [
                    'judul' => $judul !== '' ? $judul : 'Momen',
                    'periode' => $periode !== '' ? $periode : '-',
                    'isi' => $isi !== '' ? $isi : '-',
                    'urutan' => $urutan++,
                ];
            }
            $invitation->loveStories()->delete();
            foreach ($rows as $row) {
                $invitation->loveStories()->create($row);
            }
        }

        // 3. Rekening Digital sesuai kolom migration digital_wallets: penyedia, no_rekening, atas_nama
        if ($request->boolean('wallets_present') || array_key_exists('wallets', $validated)) {
            $rows = [];
            foreach (($validated['wallets'] ?? []) as $wallet) {
                if (! is_array($wallet)) {
                    continue;
                }
                $penyedia = trim((string) ($wallet['penyedia'] ?? $wallet['bank'] ?? ''));
                $noRek = trim((string) ($wallet['no_rekening'] ?? ''));
                $atasNama = trim((string) ($wallet['atas_nama'] ?? ''));
                if ($noRek === '' && $penyedia === '') {
                    continue;
                }
                $rows[] = [
                    'penyedia' => $penyedia !== '' ? $penyedia : 'BANK',
                    'no_rekening' => $noRek,
                    'atas_nama' => $atasNama !== '' ? $atasNama : '-',
                ];
            }
            $invitation->wallets()->delete();
            foreach ($rows as $row) {
                $invitation->wallets()->create($row);
            }
        }

        // 4. Hapus foto galeri yang dicentang (opsional, agar bisa kembali ke galeri bawaan)
        if (! empty($validated['delete_gallery_ids'])) {
            $toDelete = $invitation->galleries()->whereIn('id', $validated['delete_gallery_ids'])->get();
            foreach ($toDelete as $item) {
                if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                    Storage::disk('public')->delete($item->foto);
                }
                $item->delete();
            }
        }

        // 5. Tambah foto galeri baru sesuai kolom migration invitation_galleries: foto, urutan
        if ($request->hasFile('galleries')) {
            $lastOrder = (int) $invitation->galleries()->max('urutan');
            foreach ($request->file('galleries') as $file) {
                if ($invitation->galleries()->count() >= 10) {
                    break;
                }
                $path = $this->storeUploadSafely($file, 'invitations/galleries', null);
                if ($path) {
                    $lastOrder++;
                    $invitation->galleries()->create([
                        'foto' => $path,
                        'urutan' => $lastOrder,
                    ]);
                }
            }
        }
    }

    public function checkout(Invitation $invitation)
    {
        abort_if((int) $invitation->user_id !== (int) Auth::id(), 403);

        $invitation->loadMissing('template');

        $basePrice = (int) (optional($invitation->template)->harga ?? 129000);
        if ($basePrice <= 0) {
            $basePrice = 129000;
        }

        $order = $invitation->orders()->latest()->first();

        if (! $order) {
            $uniqueCode = random_int(100, 999);
            $order = $this->createPendingOrder($invitation, $invitation->template, $basePrice, $uniqueCode);
        }

        $price = $order->base_price ?: $basePrice;

        $adminWa = '6281234567890';
        if (class_exists(Setting::class)) {
            try {
                $rawWa = method_exists(Setting::class, 'getValue')
                    ? Setting::getValue('admin_whatsapp', $adminWa)
                    : (Setting::where('key', 'admin_whatsapp')->value('value') ?? $adminWa);
                $cleaned = preg_replace('/[^0-9]/', '', (string) $rawWa);
                if ($cleaned !== '') {
                    $adminWa = $cleaned;
                }
            } catch (\Throwable $e) {
            }
        }

        $invoiceCode = $order->invoice_code ?? '-';
        $totalFormatted = number_format((int) $order->amount, 0, ',', '.');
        $pesanWa = "Halo Admin ENAI Invitation, saya sudah upload bukti pembayaran undangan /{$invitation->slug} (Invoice: {$invoiceCode}, Total: Rp {$totalFormatted}). Mohon di-ACC ya.";
        $linkKonfirmasiWa = 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($pesanWa);

        return view('customer.invitations.checkout', compact('invitation', 'order', 'adminWa', 'price', 'linkKonfirmasiWa'));
    }

    public function processCheckout(Request $request, Invitation $invitation)
    {
        abort_if((int) $invitation->user_id !== (int) Auth::id(), 403);

        $request->validate([
            'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'payment_proof_base64' => ['nullable', 'string'],
        ]);

        $proofPath = null;

        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payments/proofs', 'public');
        } elseif ($request->filled('payment_proof_base64')) {
            $raw = (string) $request->input('payment_proof_base64');
            if (preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/', $raw, $matches)) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                $binary = base64_decode($matches[2], true);
                if ($binary !== false) {
                    $filename = 'payments/proofs/' . Str::uuid() . '.' . $ext;
                    Storage::disk('public')->put($filename, $binary);
                    $proofPath = $filename;
                }
            }
        }

        if (! $proofPath) {
            return back()->withErrors([
                'payment_proof' => 'Silakan pilih file bukti transfer terlebih dahulu.',
            ]);
        }

        $invitation->loadMissing('template');
        $basePrice = (int) (optional($invitation->template)->harga ?? 129000);
        if ($basePrice <= 0) {
            $basePrice = 129000;
        }

        $order = $invitation->orders()->latest()->first();

        if (! $order) {
            $order = $this->createPendingOrder($invitation, $invitation->template, $basePrice, random_int(100, 999));
        }

        $order->update([
            'payment_proof' => $proofPath,
            'paid_at' => Carbon::now(),
            'status' => $order->status === 'approved' ? 'approved' : 'pending',
        ]);

        if (class_exists(ActivityLog::class) && method_exists(ActivityLog::class, 'record')) {
            try {
                ActivityLog::record(
                    'UPLOAD_PAYMENT_PROOF',
                    "Customer mengunggah bukti pembayaran {$order->invoice_code} untuk undangan /{$invitation->slug}"
                );
            } catch (\Throwable $e) {
            }
        }

        return redirect()
            ->route('customer.invitations.checkout', $invitation->id)
            ->with('success', "Bukti pembayaran untuk /{$invitation->slug} berhasil dikirim. Menunggu ACC Admin.");
    }

    public function destroy(Invitation $invitation)
    {
        abort_if((int) $invitation->user_id !== (int) Auth::id(), 403);

        if ($invitation->is_active) {
            return redirect()
                ->route('customer.dashboard')
                ->withErrors(['invitation' => 'Undangan yang sudah di-ACC Admin tidak dapat dibatalkan dari akun customer.']);
        }

        $slug = $invitation->slug;

        // Hapus file bukti pembayaran & galeri terkait jika ada
        foreach ($invitation->orders as $order) {
            if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                Storage::disk('public')->delete($order->payment_proof);
            }
        }
        foreach ($invitation->galleries as $gallery) {
            if ($gallery->foto && Storage::disk('public')->exists($gallery->foto)) {
                Storage::disk('public')->delete($gallery->foto);
            }
        }

        $invitation->delete();

        if (class_exists(ActivityLog::class) && method_exists(ActivityLog::class, 'record')) {
            try {
                ActivityLog::record('CANCEL_INVITATION', "Customer membatalkan pesanan undangan /{$slug} sebelum ACC Admin");
            } catch (\Throwable $e) {
            }
        }

        return redirect()
            ->route('customer.dashboard')
            ->with('success', "Pesanan undangan /{$slug} berhasil dibatalkan.");
    }

    protected function createPendingOrder(Invitation $invitation, ?Template $template, int $basePrice, int $uniqueCode): Order
    {
        return Order::create([
            'invoice_code' => 'INV-' . strtoupper(Str::random(8)),
            'user_id' => $invitation->user_id,
            'invitation_id' => $invitation->id,
            'template_id' => $template?->id ?? $invitation->template_id,
            'base_price' => $basePrice,
            'unique_code' => $uniqueCode,
            'amount' => $basePrice + $uniqueCode,
            'status' => 'pending',
        ]);
    }

    protected function generateUniqueSlug(string $pria, string $wanita): string
    {
        $base = Str::slug(trim($pria . ' ' . $wanita));
        if ($base === '') {
            $base = 'undangan';
        }

        $slug = $base . '-' . Str::lower(Str::random(5));
        while (Invitation::where('slug', $slug)->exists()) {
            $slug = $base . '-' . Str::lower(Str::random(5));
        }

        return $slug;
    }

    protected function storeUploadSafely($file, string $folder, ?string $defaultPath): ?string
    {
        if (! $file) {
            return $defaultPath;
        }

        return $file->store($folder, 'public');
    }
}
