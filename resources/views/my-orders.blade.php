@extends('layout')

@section('content')
<a href="{{ route('home') }}" class="underline">&larr; Kembali ke Menu</a>
<h1 class="text-2xl font-bold my-4">Pesanan Saya</h1>

@php
    [$finished, $active] = $myOrders->partition(fn ($o) => in_array($o->status, ['selesai', 'dibatalkan']));
@endphp

<h2 class="font-bold text-xl mb-2">Sedang Berjalan</h2>
@forelse ($active as $o)
    @include('order-row', ['o' => $o])
@empty
    <p class="card mb-3">Tidak ada pesanan yang sedang berjalan.</p>
@endforelse

@if ($finished->isNotEmpty())
    <details class="my-4">
        <summary class="cursor-pointer font-bold mb-2">Riwayat ({{ $finished->count() }})</summary>
        @foreach ($finished as $o)
            @include('order-row', ['o' => $o])
        @endforeach
    </details>
@endif

<form method="POST" action="{{ route('order.track') }}" class="card mt-4">
    @csrf
    <b>Pesanan tidak muncul? Lacak di sini</b>
    <input name="code" class="input" placeholder="Kode pesanan (BS-...)" value="{{ old('code') }}" required>
    <input name="phone" type="tel" class="input" placeholder="No. HP saat memesan" value="{{ old('phone') }}" required>
    <button class="btn w-full">Cari Pesanan</button>
</form>
@endsection
