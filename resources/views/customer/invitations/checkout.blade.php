@extends('layouts.dashboard')
@section('title', 'Checkout Pembayaran QRIS')
@section('header', 'Checkout Pembayaran QRIS')

@section('content')
@php
    $invoiceCode = $order->invoice_code ?? ('INV-' . strtoupper(substr(md5((string) ($invitation->id ?? '0')), 0, 8)));
    $basePrice = (int) ($order->base_price ?? ($price ?? optional($invitation->template)->harga ?? 129000));
    $uniqueCode = (int) ($order->unique_code ?? 0);
    $totalAmount = (int) ($order->amount ?? ($basePrice + $uniqueCode));
    $paymentProof = $order->payment_proof ?? ($order->proof_path ?? null);
    $waLink = $linkKonfirmasiWa ?? '#';
@endphp

<div class="max-w-2xl bg-white border border-stone-200 p-6 sm:p-8 rounded-xl space-y-6">
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 text-xs rounded-lg">
            {{ session('info') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 text-xs rounded-lg space-y-1">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="border-b border-stone-100 pb-4">
        <p class="text-xs uppercase tracking-wider text-stone-400">Invoice</p>
        <h2 class="font-serif text-2xl text-stone-900">{{ $invoiceCode }}</h2>
        <p class="text-sm text-stone-600 mt-1">
            Undangan: <strong>{{ $invitation->panggilan_pria ?? 'Pria' }} & {{ $invitation->panggilan_wanita ?? 'Wanita' }}</strong> (<code>/{{ $invitation->slug }}</code>)
        </p>
    </div>

    <div class="bg-stone-50 border border-stone-200 p-4 rounded-lg space-y-2 text-sm">
        <div class="flex justify-between">
            <span class="text-stone-600">Harga Template</span>
            <span>Rp {{ number_format($basePrice, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-stone-600">Kode Unik</span>
            <span class="font-semibold">+{{ $uniqueCode }}</span>
        </div>
        <div class="flex justify-between pt-2 border-t border-stone-200 text-base font-bold text-stone-900">
            <span>Total Bayar QRIS</span>
            <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center p-4 border border-dashed border-stone-300 rounded-lg">
        <img src="{{ asset('images/qris.png') }}" alt="QRIS Pembayaran" class="w-56 h-56 object-contain mb-2">
        <p class="text-xs text-stone-500 text-center">
            Scan QRIS di atas lalu transfer tepat <strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong> agar mudah diverifikasi Admin.
        </p>
    </div>

    <form action="{{ route('customer.invitations.checkout.store', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 border-t border-stone-100 pt-4">
        @csrf
        <input type="hidden" name="payment_proof_base64" id="payment_proof_base64">
        <input type="hidden" name="payment_proof_name" id="payment_proof_name">

        <div>
            <label for="payment_proof" class="block text-xs uppercase tracking-wider text-stone-700 font-semibold mb-2">
                Upload Bukti Transfer / Pembayaran
            </label>
            <input type="file" name="payment_proof" id="payment_proof" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-xs text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 border border-stone-300 rounded-lg p-1.5">
            <p class="text-[11px] text-stone-400 mt-1">Format JPG, JPEG, PNG, atau WEBP (maks. 10 MB).</p>
        </div>

        @if(!empty($paymentProof))
            @php $customerProofUrl = str_starts_with($paymentProof, 'http') ? $paymentProof : asset('storage/' . $paymentProof); @endphp
            <div class="p-3 bg-emerald-50/60 border border-emerald-200 rounded-lg flex items-center gap-4">
                <button type="button" onclick="openCheckoutProofModal('{{ $customerProofUrl }}')" class="shrink-0 cursor-pointer">
                    <img src="{{ $customerProofUrl }}" alt="Bukti Transfer" class="w-16 h-16 object-cover rounded border border-emerald-200">
                </button>
                <div class="text-xs text-stone-700">
                    <div class="font-semibold text-emerald-800">Bukti pembayaran sudah terunggah</div>
                    <button type="button" onclick="openCheckoutProofModal('{{ $customerProofUrl }}')" class="underline text-emerald-700 hover:text-emerald-900 cursor-pointer">
                        Lihat ukuran penuh
                    </button>
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 border border-stone-300 text-xs uppercase tracking-wider rounded-lg">
                    Kembali ke Dashboard
                </a>
                @if(!$invitation->is_active)
                    <button type="button"
                            onclick="if (confirm('Yakin ingin membatalkan pesanan undangan /{{ $invitation->slug }}?')) document.getElementById('cancel-order-form').submit();"
                            class="px-5 py-2.5 border border-red-300 text-red-700 text-xs uppercase tracking-wider rounded-lg hover:bg-red-50 cursor-pointer">
                        Batalkan Pesanan
                    </button>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="submit" class="px-5 py-2.5 bg-stone-900 text-white text-xs uppercase tracking-wider rounded-lg hover:bg-stone-800">
                    Kirim Bukti Pembayaran
                </button>

                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 bg-emerald-700 text-white text-xs uppercase tracking-wider rounded-lg hover:bg-emerald-800">
                    Konfirmasi via WhatsApp
                </a>
            </div>
        </div>
    </form>

    @if(!$invitation->is_active)
        <form id="cancel-order-form" action="{{ route('customer.invitations.destroy', $invitation->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif
</div>

<div id="checkoutProofModal"
     onclick="closeCheckoutProofModal()"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 cursor-pointer">
    <img id="checkoutProofModalImg"
         src=""
         alt="Bukti Pembayaran"
         class="max-h-[92vh] max-w-[92vw] object-contain">
</div>

<script>
    document.getElementById('payment_proof')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const base64Input = document.getElementById('payment_proof_base64');
        const nameInput = document.getElementById('payment_proof_name');
        if (!file || !base64Input || !nameInput) return;

        nameInput.value = file.name || 'bukti.png';
        const reader = new FileReader();
        reader.onload = function () {
            base64Input.value = typeof reader.result === 'string' ? reader.result : '';
        };
        reader.readAsDataURL(file);
    });

    function openCheckoutProofModal(url) {
        const modal = document.getElementById('checkoutProofModal');
        const img = document.getElementById('checkoutProofModalImg');
        if (!modal || !img) return;
        img.src = url;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCheckoutProofModal() {
        const modal = document.getElementById('checkoutProofModal');
        const img = document.getElementById('checkoutProofModalImg');
        if (!modal || !img) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        img.src = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeCheckoutProofModal();
        }
    });
</script>
@endsection