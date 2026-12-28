@extends('layout')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<a href="{{ route('home') }}" class="underline">&larr; Kembali ke Menu</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold">Pesanan {{ $order->code }}</h1>
    <p>{{ $order->customer_name }} &middot; {{ \App\Models\Order::DELIVERY[$order->delivery_method] }}</p>

    <div class="grid grid-cols-4 gap-1 my-4">
        @foreach (['Diterima', 'Diproses', 'Siap / Dikirim', 'Selesai'] as $i => $label)
            <div class="step {{ $i <= $order->step() ? 'on' : '' }}" data-step="{{ $i }}">{{ $label }}</div>
        @endforeach
    </div>

    <p>Status pesanan: <b data-status>{{ \App\Models\Order::STATUS[$order->status] }}</b></p>
    <p>Pembayaran: <b data-payment>{{ \App\Models\Order::PAYMENT_STATUS[$order->payment_status] }}</b></p>
    <hr class="my-3">
    @foreach ($order->items as $item)
        <div class="flex justify-between">
            <span>{{ $item->qty }}x {{ $item->product_name }}</span>
            <span>{{ $rp($item->price * $item->qty) }}</span>
        </div>
    @endforeach
    @if ($order->custom)
        <p class="text-sm mt-2">Custom: {{ implode(', ', $order->custom) }}</p>
    @endif
    <div class="flex justify-between font-bold text-xl text-pink-600 mt-3">
        <span>Total</span><span>{{ $rp($order->total) }}</span>
    </div>
</div>

@if ($order->payment_status !== 'lunas' && $order->status !== 'dibatalkan')
    <div class="card mb-4" data-paycard>
        <div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3" data-rejected @if ($order->payment_status !== 'ditolak') hidden @endif>
            <b>Bukti pembayaran ditolak admin.</b>
            <p>Alasan: <span data-reason>{{ $order->reject_reason }}</span></p>
            <p class="text-sm">Silakan upload ulang bukti yang benar.</p>
        </div>
        <h2 class="font-bold text-xl mb-2">Cara Bayar: {{ \App\Models\Order::PAYMENT[$order->payment_method] }}</h2>

        @if ($order->payment_method === 'cash')
            <p>Tunjukkan kode <b>{{ $order->code }}</b> dan bayar {{ $rp($order->total) }} di kasir.</p>
        @else
            @if ($order->payment_method === 'qris')
                @if ($qris = \App\Support\Media::url('qris'))
                    <img src="{{ $qris }}" alt="QRIS" class="mx-auto max-w-xs w-full">
                    <p class="text-center text-sm">Scan lalu bayar tepat {{ $rp($order->total) }}</p>
                @else
                    <p class="text-red-600">QRIS belum diupload. Silakan chat admin.</p>
                @endif
            @else
                <p>Transfer {{ $rp($order->total) }} ke:</p>
                <p class="text-lg">{{ $toko['bank'] }} <b id="rekening">{{ $toko['rekening'] }}</b></p>
                <p>a.n. {{ $toko['atas_nama'] }}</p>
                <button type="button" class="btn-light mt-2" id="copy">Salin Nomor Rekening</button>
            @endif

            <p class="mt-3 text-amber-600 font-bold" data-waiting @if ($order->payment_status !== 'verifikasi') hidden @endif>Bukti sudah terkirim, menunggu dicek admin.</p>

            <form method="POST" action="{{ route('order.proof', $order) }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                <label>{{ $order->payment_proof ? 'Ganti bukti pembayaran' : 'Upload bukti pembayaran' }}</label>
                <input type="file" name="proof" accept="image/*" class="input" required>
                <button class="btn w-full">Kirim Bukti</button>
            </form>
        @endif
    </div>
@endif

@include('wa-help')

@include('chat', ['url' => route('order.chat', $order), 'me' => 'pembeli', 'title' => 'Chat Admin'])

@if ($order->canCancel())
    <details class="card mb-4" data-cancel @if ($errors->has('cancel_reason') || $errors->has('agree')) open @endif>
        <summary class="font-bold text-red-600 cursor-pointer">Batalkan Pesanan</summary>
        <div class="rounded-xl bg-amber-50 text-amber-800 p-3 my-3 text-sm">
            <b>Peringatan:</b> pembatalan tidak bisa diurungkan.
            <p>Uang <b>tidak dapat dikembalikan</b> jika pesanan custom sudah siap.</p>
        </div>
        <form method="POST" action="{{ route('order.cancel', $order) }}" onsubmit="return confirm(this.agree.required ? 'Uang Anda TIDAK dikembalikan. Tetap batalkan pesanan?' : 'Yakin ingin membatalkan pesanan ini?')">
            @csrf
            <label>Alasan membatalkan *</label>
            <textarea name="cancel_reason" maxlength="200" class="input" required>{{ old('cancel_reason') }}</textarea>
            <label class="block rounded-xl bg-red-50 text-red-700 p-3 mb-3" data-norefund @if (! $order->noRefundIfCancelled()) hidden @endif>
                <input type="checkbox" name="agree" value="1" @required($order->noRefundIfCancelled())>
                Pesanan custom saya sudah siap. Saya setuju uang tidak dikembalikan.
            </label>
            <button class="btn !bg-red-600 w-full">Batalkan Pesanan</button>
        </form>
    </details>
@endif

@if ($order->status === 'dibatalkan' && $order->cancel_reason)
    <div class="card mb-4 !bg-red-50 text-red-700">
        <b>Pesanan dibatalkan.</b>
        <p>Alasan: {{ $order->cancel_reason }}</p>
        <p>{{ $order->no_refund ? 'Uang tidak dapat dikembalikan.' : 'Jika sudah membayar, hubungi admin lewat chat untuk pengembalian dana.' }}</p>
    </div>
@endif

<p class="text-sm">Catat kode <b>{{ $order->code }}</b>. Pesanan bisa dilacak dari halaman utama dengan kode dan no. HP.</p>
@endsection

@section('script')
<script>
    const copy = document.getElementById('copy');
    if (copy) copy.onclick = async () => {
        try {
            await navigator.clipboard.writeText(document.getElementById('rekening').textContent.replace(/\D/g, ''));
            copy.textContent = 'Tersalin!';
        } catch (e) {
            copy.textContent = 'Gagal, salin manual ya';
        }
    };
</script>
@endsection
