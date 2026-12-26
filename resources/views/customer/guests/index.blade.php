@extends('layouts.dashboard')
@section('title', 'Kelola Daftar Tamu — CHARA')

@section('content')
@php
    $guests = $guests ?? collect();
    $groomNick = $invitation->panggilan_pria ?? $invitation->nama_pria ?? 'Mempelai Pria';
    $brideNick = $invitation->panggilan_wanita ?? $invitation->nama_wanita ?? 'Mempelai Wanita';
@endphp
<div class="space-y-8">
    <div class="bg-white border border-stone-200 p-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="font-serif text-2xl">Daftar Tamu: {{ $groomNick }} & {{ $brideNick }}</h2>
            <p class="text-xs text-stone-500 mt-1">
                Link Undangan Publik:
                <a href="{{ url('/' . $invitation->slug) }}" target="_blank" class="underline text-stone-800">{{ url('/' . $invitation->slug) }}</a>
            </p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="text-xs uppercase underline">Kembali ke Dashboard</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <form action="{{ route('customer.guests.store') }}" method="POST" class="bg-white border border-stone-200 p-6 space-y-3">
            @csrf
            <input type="hidden" name="invitation_id" value="{{ $invitation->id }}">
            <h3 class="font-serif text-lg">Tambah Tamu Manual</h3>
            <input type="text" name="nama" placeholder="Nama Tamu (mis: Bpk. Budi Santoso) *" required class="w-full border border-stone-300 px-3 py-2 text-sm">
            <input type="text" name="no_hp" placeholder="Nomor WhatsApp (628xxx - Opsional)" class="w-full border border-stone-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-stone-900 text-white px-5 py-2 text-xs uppercase tracking-widest">Tambah Tamu</button>
        </form>

        <div class="bg-white border border-stone-200 p-6 space-y-2 text-xs text-stone-600">
            <h3 class="font-serif text-lg text-stone-900">Info Impor & Generator</h3>
            <p>Fitur impor CSV dan reset token generator belum didaftarkan di <code>routes/web.php</code>.</p>
            <p>Kamu tetap bisa menambah tamu manual di samping dan membagikan link personal dari tabel di bawah.</p>
        </div>
    </div>

    <div class="bg-white border border-stone-200 p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="py-3">Nama Tamu</th>
                    <th class="py-3">No. WA</th>
                    <th class="py-3">Status Kirim</th>
                    <th class="py-3 text-right">Bagikan & Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($guests as $g)
                @php
                    $personalUrl = url("/{$invitation->slug}?to=" . urlencode($g->nama));
                    $waMsg = urlencode("Kepada Yth. {$g->nama},\n\nTanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir di acara pernikahan {$groomNick} & {$brideNick}.\n\nBuka undangan digital:\n{$personalUrl}");
                    $waUrl = $g->no_hp ? "https://wa.me/{$g->no_hp}?text={$waMsg}" : "https://wa.me/?text={$waMsg}";
                @endphp
                <tr>
                    <td class="py-3 font-medium">{{ $g->nama }}</td>
                    <td class="py-3 text-stone-500">{{ $g->no_hp ?? '-' }}</td>
                    <td class="py-3">
                        <span class="text-xs px-2 py-0.5 border {{ ($g->status_kirim ?? false) ? 'bg-emerald-50 border-emerald-300 text-emerald-700' : 'bg-stone-50 border-stone-300 text-stone-500' }}">
                            {{ ($g->status_kirim ?? false) ? 'Terkirim' : 'Belum Dikirim' }}
                        </span>
                    </td>
                    <td class="py-3 text-right space-x-2">
                        <button type="button" onclick="copyPersonalLink('{{ $personalUrl }}')" class="underline text-xs">Salin Link</button>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-700 text-white px-2.5 py-1 text-xs">Kirim WA</a>
                        <form action="{{ route('customer.guests.destroy', $g->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 text-xs underline ml-1">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-6 text-center text-stone-400 text-xs">Belum ada data tamu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyPersonalLink(url) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url);
    }
    if (window.Swal) {
        Swal.fire('Tersalin!', 'Link personal berhasil disalin', 'success');
    } else {
        alert('Link personal berhasil disalin');
    }
}
</script>
@endpush