@extends('layout')
@section('width', 'max-w-6xl')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

@include('admin.header', ['tab' => 'closing'])

<form method="GET" class="card mb-4 flex flex-wrap gap-2 items-center">
    <b class="flex-1">{{ $label }}</b>
    <input type="date" name="date" value="{{ $date }}" max="{{ now('Asia/Jakarta')->toDateString() }}" class="border rounded-xl p-2" onchange="this.form.submit()">
    <a href="{{ route('admin.closing') }}" class="btn-light">Hari Ini</a>
    <a href="{{ route('admin.closing.print', ['date' => $date]) }}" target="_blank" class="btn">Cetak Closing</a>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
    <div class="card">Total Penjualan<div class="text-2xl font-bold text-pink-600">{{ $rp($total) }}</div></div>
    @foreach (\App\Models\Order::PAYMENT as $key => $name)
        <div class="card">{{ $name }}<div class="text-2xl font-bold">{{ $rp($methods[$key]) }}</div></div>
    @endforeach
    <div class="card">Pesanan Masuk<div class="text-2xl font-bold">{{ $orders->count() }}</div></div>
    <div class="card">Selesai<div class="text-2xl font-bold">{{ $done }}</div></div>
    <div class="card">Masih Berjalan<div class="text-2xl font-bold">{{ $running }}</div></div>
    <div class="card">Dibatalkan<div class="text-2xl font-bold">{{ $cancelled }}</div></div>
</div>

@if ($running || $unpaid)
    <div class="card mb-4 !bg-amber-50">Perhatian: {{ $running }} pesanan belum selesai, belum dibayar {{ $rp($unpaid) }}.</div>
@endif
@if ($refunds->isNotEmpty())
    <div class="card mb-4 !bg-red-50">Cek pengembalian dana: {{ $refunds->pluck('code')->implode(', ') }}</div>
@endif

<div class="grid md:grid-cols-2 gap-4 mb-4">
    <div class="card">
        <h2 class="font-bold text-xl mb-2">Menu Terjual</h2>
        @forelse ($sold as $name => $row)
            <div class="flex justify-between border-b py-2">
                <span>{{ $row['qty'] }}x {{ $name }}</span><b>{{ $rp($row['total']) }}</b>
            </div>
        @empty
            <p>Belum ada penjualan.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('admin.closing.store') }}" class="card">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <h2 class="font-bold text-xl mb-2">Tutup Kasir</h2>

        @if ($closing)
            <p class="text-green-600 font-bold mb-2">Sudah ditutup ({{ $closing->updated_at->timezone('Asia/Jakarta')->format('d/m H:i') }})</p>
            @if ((int) $closing->total_sales !== (int) $total)
                <p class="text-red-600 mb-2">Penjualan berubah setelah ditutup. Simpan ulang closing.</p>
            @endif
        @endif

        <label>Modal awal di laci<input type="number" min="0" name="opening_cash" id="opening" class="input" value="{{ old('opening_cash', $closing->opening_cash ?? 0) }}" required></label>
        <label>Pengeluaran tunai hari ini<input type="number" min="0" name="expense" id="expense" class="input" value="{{ old('expense', $closing->expense ?? 0) }}" required></label>
        <p class="mb-3">Uang tunai seharusnya: <b id="expected" data-cash="{{ $methods['cash'] }}"></b></p>
        <label>Uang tunai yang dihitung<input type="number" min="0" name="counted_cash" id="counted" class="input" value="{{ old('counted_cash', $closing->counted_cash ?? '') }}" required></label>
        <p class="mb-3">Selisih: <b id="difference"></b></p>
        <label>Catatan<textarea name="note" maxlength="500" class="input">{{ old('note', $closing->note ?? '') }}</textarea></label>
        <button class="btn w-full">{{ $closing ? 'Simpan Ulang Closing' : 'Simpan Closing' }}</button>
    </form>
</div>

<div class="card mb-4 overflow-x-auto">
    <h2 class="font-bold text-xl mb-2">Daftar Pesanan</h2>
    <table class="w-full text-sm text-left">
        <tr class="bg-pink-50"><th class="p-2">Jam</th><th>Kode</th><th>Nama</th><th>Total</th><th>Bayar</th><th>Status</th></tr>
        @foreach ($orders as $o)
            <tr class="border-t">
                <td class="p-2">{{ $o->created_at->timezone('Asia/Jakarta')->format('H:i') }}</td>
                <td><a class="underline" href="{{ route('admin.order.detail', $o) }}">{{ $o->code }}</a></td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $rp($o->total) }}</td>
                <td>{{ \App\Models\Order::PAYMENT_STATUS[$o->payment_status] }}</td>
                <td>{{ \App\Models\Order::STATUS[$o->status] }}</td>
            </tr>
        @endforeach
    </table>
</div>

<div class="card mb-4">
    <h2 class="font-bold text-xl mb-2">Riwayat Closing</h2>
    @forelse ($history as $h)
        <a href="{{ route('admin.closing', ['date' => $h->date]) }}" class="flex justify-between border-b py-2">
            <span class="underline">{{ $h->date }}</span>
            <span>{{ $rp($h->total_sales) }} &middot; selisih {{ $rp($h->difference) }}</span>
        </a>
    @empty
        <p>Belum ada closing.</p>
    @endforelse
</div>

<p class="mb-3">Sepanjang waktu: lunas <b>{{ $rp($allPaid) }}</b>, belum lunas <b>{{ $rp($allUnpaid) }}</b></p>
<a href="{{ route('admin.export') }}" class="btn">Unduh Semua Penjualan (CSV / Excel)</a>
@endsection

@section('script')
<script>
    const el = (id) => document.getElementById(id);
    const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');

    function count() {
        const expected = +el('opening').value + +el('expected').dataset.cash - +el('expense').value;
        el('expected').textContent = rupiah(expected);
        el('difference').textContent = el('counted').value === '' ? '-' : rupiah(+el('counted').value - expected);
    }

    ['opening', 'expense', 'counted'].forEach(id => el(id).oninput = count);
    count();
</script>
@endsection
