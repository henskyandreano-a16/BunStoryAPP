@extends('layout')

@section('content')
<a href="{{ route('admin.index') }}" class="underline">&larr; Kembali ke Admin</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold">{{ $order->code }}</h1>
    <p>{{ $order->customer_name }} &middot; {{ $order->phone }}</p>
    @foreach ($order->items as $item)
        <p>{{ $item->qty }}x {{ $item->product_name }}</p>
    @endforeach
    <p class="font-bold">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</p>

    @include('admin.cancel-info')

    <form method="POST" action="{{ route('admin.order.update', $order) }}" class="mt-3">
        @csrf @method('PATCH')
        <label>Status Pembayaran</label>
        <select name="payment_status" class="input">
            @foreach (\App\Models\Order::PAYMENT_STATUS as $k => $v)
                <option value="{{ $k }}" @selected($order->payment_status === $k) @disabled($k === 'ditolak' && $order->payment_status !== $k)>{{ $v }}</option>
            @endforeach
        </select>
        <label>Status Pesanan</label>
        <select name="status" class="input">
            @foreach (\App\Models\Order::STATUS as $k => $v)
                <option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn w-full">Update Status</button>
    </form>
    @if ($order->payment_proof)
        <a href="{{ route('admin.order.proof', $order) }}" target="_blank" class="btn-light mt-3">Lihat Bukti</a>
    @endif
    @include('admin.reject')
</div>

@include('chat', ['url' => route('admin.chat', $order), 'me' => 'admin', 'title' => 'Chat dengan Pembeli'])
@endsection
