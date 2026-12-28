@extends('layout')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $open = $toko['is_open'] === '1';
@endphp

<header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-pink-300 to-pink-500 text-white p-6 mb-4">
    @include('sando', ['class' => 'float absolute right-4 top-4 w-24 h-24'])
    @include('sando', ['class' => 'float absolute right-24 bottom-3 w-12 h-12', 'style' => 'animation-delay:-2s'])
    @if ($logo = \App\Support\Media::url('logo'))
        <img src="{{ $logo }}" alt="Logo" class="w-24 h-24 rounded-full object-cover bg-white border-4 border-white mb-3">
    @else
        <div class="w-24 h-24 rounded-full bg-white text-pink-500 flex items-center justify-center mb-3">Logo</div>
    @endif
    <h1 class="text-3xl font-bold">Bun Story</h1>
    <p>Nikmat Sando &amp; Daging Segar Dalam Sekali Klik</p>
    <span class="inline-block mt-2 rounded-full bg-white/30 px-3 py-1 text-sm font-bold">{{ $open ? 'Toko Buka' : 'Toko Tutup' }}</span>
    @if ($reviewCount)
        <a href="{{ route('reviews') }}" class="inline-block mt-2 rounded-full bg-white/30 px-3 py-1 text-sm font-bold">&#9733; {{ $rating }} dari {{ $reviewCount }} ulasan</a>
    @endif
    <a href="#order" class="relative block w-fit mt-4 rounded-full bg-white text-pink-600 font-bold px-5 py-2 shadow">Lihat Menu &darr;</a>
</header>

@if ($products->isNotEmpty())
    <div class="overflow-hidden rounded-full bg-amber-300 text-amber-900 font-bold text-sm py-2 mb-4" aria-hidden="true">
        <div class="ribbon">
            @for ($copy = 0; $copy < 2; $copy++)
                <div class="flex shrink-0">
                    @for ($n = 0; $n < max(1, (int) ceil(8 / $products->count())); $n++)
                        @foreach ($products as $p)
                            <span class="px-4 whitespace-nowrap">&#10022; {{ $p->name }}</span>
                        @endforeach
                    @endfor
                </div>
            @endfor
        </div>
    </div>
@endif

@if ($toko['info'])
    <div class="card mb-4 !bg-amber-50">{{ $toko['info'] }}</div>
@endif

<div class="grid grid-cols-2 gap-2 mb-4">
    <a href="{{ route('orders.mine') }}" class="btn-light">
        Pesanan Saya
        @if ($activeCount = $myOrders->whereNotIn('status', ['selesai', 'dibatalkan'])->count())
            <span class="ml-1 rounded-full bg-pink-500 text-white text-xs px-2 py-1">{{ $activeCount }}</span>
        @endif
    </a>
    <a href="{{ route('reviews') }}" class="btn-light">&#9733; Ulasan &amp; Saran</a>
</div>

<a href="{{ route('photobooth') }}" class="card reveal flex items-center gap-4 mb-4 !bg-gradient-to-r from-amber-100 to-pink-100">
    <div class="float text-5xl" aria-hidden="true">&#128248;</div>
    <div class="flex-1">
        <b class="text-lg text-pink-600">Foto Bareng BunStory</b>
        <p class="text-sm">Pilih bingkai lucu, pose, lalu bagikan!</p>
    </div>
    <span class="btn">Coba</span>
</a>

<div class="card mb-4">
    <b class="block mb-2 text-center">Cara pesan</b>
    <div class="grid grid-cols-4 gap-2 text-center text-xs">
        @foreach (['&#129386;' => 'Pilih menu', '&#128221;' => 'Isi data', '&#128179;' => 'Bayar', '&#128172;' => 'Pantau & chat'] as $icon => $step)
            <div class="reveal" style="animation-delay: {{ $loop->index * .15 }}s">
                <div class="mx-auto mb-1 flex h-12 w-12 items-center justify-center rounded-full bg-pink-100 text-2xl">{!! $icon !!}</div>
                {{ $loop->iteration }}. {{ $step }}
            </div>
        @endforeach
    </div>
</div>

@if ($favorites->isNotEmpty())
    <h2 class="font-bold text-xl mb-2">&#128293; Paling Sering Dipesan</h2>
    <div class="flex gap-3 overflow-x-auto pb-3 mb-3">
        @foreach ($favorites as $p)
            <div class="card shrink-0 w-40 !p-2 text-center reveal">
                @if ($p->image)
                    <img src="{{ asset($p->image) }}" alt="{{ $p->name }}" class="h-28 w-full rounded-xl object-cover">
                @else
                    @include('sando', ['class' => 'h-28 w-full'])
                @endif
                <div class="font-semibold text-sm truncate">{{ $p->name }}</div>
                <div class="text-pink-600 font-bold text-sm mb-1">{{ $rp($p->price) }}</div>
                <button type="button" class="btn w-full !py-1 text-sm" onclick="addFavorite('{{ $p->id }}', this)">+ Tambah</button>
            </div>
        @endforeach
    </div>
@endif

<input type="search" id="search" class="input" placeholder="Cari menu...">
<div class="flex gap-2 overflow-x-auto pb-2">
    <button type="button" class="chip on" data-filter="">Semua</button>
    @foreach ($products->pluck('category')->unique() as $category)
        <button type="button" class="chip" data-filter="{{ $category }}">{{ $category }}</button>
    @endforeach
</div>

<details class="mb-2"><summary class="cursor-pointer text-green-700 font-bold">Butuh bantuan?</summary>@include('wa-help')</details>

<form method="POST" action="{{ route('order.store') }}" id="order" class="pb-28">
    @csrf

    <h2 class="font-bold text-xl my-3">1. Pilih Menu</h2>
    @forelse ($products as $p)
        <div class="card product flex items-center gap-3 mb-3 {{ $p->is_available ? '' : 'opacity-50' }}" data-category="{{ $p->category }}">
            @if ($p->image)
                <img src="{{ asset($p->image) }}" alt="{{ $p->name }}" class="w-20 h-20 rounded-xl object-cover">
            @else
                @include('sando', ['class' => 'w-20 h-20 shrink-0 rounded-xl bg-pink-100 p-2'])
            @endif
            <div class="flex-1">
                <div class="font-semibold">{{ $p->name }}</div>
                <div class="text-xs text-slate-500">{{ $p->category }}</div>
                @if ($p->description)
                    <div class="text-sm text-slate-500">{{ $p->description }}</div>
                @endif
                <div class="text-pink-600 font-bold">{{ $rp($p->price) }}</div>
            </div>
            @if ($p->is_available)
                <div class="flex items-center">
                    <button type="button" class="btn" onclick="change(this, -1)" aria-label="Kurangi">-</button>
                    <input type="number" name="qty[{{ $p->id }}]" value="{{ old('qty.'.$p->id, 0) }}" data-name="{{ $p->name }}"
                           data-price="{{ $p->price }}" class="qty w-10 text-center bg-transparent" readonly>
                    <button type="button" class="btn" onclick="change(this, 1)" aria-label="Tambah">+</button>
                </div>
            @else
                <b class="text-red-600">Habis</b>
            @endif
        </div>
    @empty
        <p>Belum ada menu.</p>
    @endforelse

    @if ($options->isNotEmpty())
        <h2 class="font-bold text-xl my-3">2. Custom Sando (Opsional)</h2>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($options as $option)
                <label class="card">
                    <input type="checkbox" name="custom[]" value="{{ $option->name }}" data-price="{{ $option->price }}" class="custom"
                           @checked(in_array($option->name, old('custom', [])))>
                    {{ $option->name }} {{ $option->price ? '(+'.$rp($option->price).')' : '' }}
                </label>
            @endforeach
        </div>
    @endif

    <h2 class="font-bold text-xl my-3">3. Data Pemesan &amp; Pembayaran</h2>
    <label>Nama Lengkap *</label>
    <input name="customer_name" value="{{ old('customer_name') }}" class="input remember" required>

    <label>No. HP / WhatsApp *</label>
    <input name="phone" type="tel" value="{{ old('phone') }}" class="input remember" placeholder="08123456789" required>

    <label>Metode Pengambilan *</label>
    <select name="delivery_method" id="delivery" class="input">
        @foreach (\App\Models\Order::DELIVERY as $key => $label)
            <option value="{{ $key }}" @selected(old('delivery_method') === $key)>{{ $label }}</option>
        @endforeach
    </select>

    <div id="addressBox">
        <label>Alamat Pengiriman *</label>
        <textarea name="address" id="address" class="input">{{ old('address') }}</textarea>
    </div>

    <label>Catatan (Opsional)</label>
    <input name="note" value="{{ old('note') }}" class="input" placeholder="Contoh: potong jadi 2 bagian">

    <label>Metode Pembayaran *</label>
    <select name="payment_method" class="input">
        @foreach (\App\Models\Order::PAYMENT as $key => $label)
            <option value="{{ $key }}" @selected(old('payment_method') === $key)>{{ $label }}</option>
        @endforeach
    </select>

    <div class="card">
        <b>Ringkasan Pesanan</b>
        <ul id="summary" class="text-sm mt-2"></ul>
    </div>

    @if ($reviews->isNotEmpty())
        <div class="flex justify-between items-center mt-5 mb-2">
            <h2 class="font-bold text-xl">Kata Pelanggan</h2>
            <a href="{{ route('reviews') }}" class="text-pink-600 underline">Lihat semua</a>
        </div>
        @foreach ($reviews as $r)
            @include('review-item', ['r' => $r])
        @endforeach
    @endif

    <div class="fixed bottom-0 inset-x-0 bg-white border-t p-4">
        <div class="max-w-xl mx-auto flex justify-between items-center">
            <div><span id="count">0 item</span><div id="total" class="text-2xl font-bold text-pink-600">Rp 0</div></div>
            <button type="submit" class="btn" id="submit" @disabled(! $open)>{{ $open ? 'Pesan Sekarang' : 'Toko Tutup' }}</button>
        </div>
    </div>
</form>
@endsection

@section('script')
<script>
    const $$ = (s) => document.querySelectorAll(s);
    const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
    let category = '';

    function total() {
        let sum = 0, count = 0;
        const summary = document.getElementById('summary');
        summary.textContent = '';
        const line = (text) => {
            const li = document.createElement('li');
            li.textContent = text;
            summary.appendChild(li);
        };
        $$('.qty').forEach(i => {
            if (+i.value > 0) {
                sum += i.value * i.dataset.price;
                count += +i.value;
                line(i.value + 'x ' + i.dataset.name + ' - ' + rupiah(i.value * i.dataset.price));
            }
        });
        if (count) $$('.custom:checked').forEach(c => { sum += +c.dataset.price; line('Custom: ' + c.value); });
        if (!count) line('Belum ada menu yang dipilih.');
        document.getElementById('total').textContent = rupiah(sum);
        document.getElementById('count').textContent = count + ' item';
        return count;
    }

    function change(button, step) {
        const input = button.parentElement.querySelector('.qty');
        input.value = Math.min(100, Math.max(0, +input.value + step));
        total();
        mark(input);
    }

    // Tandai menu yang dipilih dan beri efek kecil
    function mark(input) {
        input.closest('.product').classList.toggle('picked', +input.value > 0);
        [input, document.getElementById('total')].forEach(el => {
            el.classList.remove('pop');
            void el.offsetWidth;
            el.classList.add('pop');
        });
    }

    function addFavorite(id, button) {
        const input = document.querySelector(`[name="qty[${id}]"]`);
        if (!input) return;
        change(input, 1);
        button.textContent = `\u2713 ${input.value} di keranjang`;
    }

    function filter() {
        const q = document.getElementById('search').value.toLowerCase();
        $$('.product').forEach(card => {
            const show = card.textContent.toLowerCase().includes(q) && (!category || card.dataset.category === category);
            card.style.display = show ? '' : 'none';
        });
    }

    $$('.chip').forEach(chip => chip.onclick = () => {
        category = chip.dataset.filter;
        $$('.chip').forEach(c => c.classList.toggle('on', c === chip));
        filter();
    });
    document.getElementById('search').oninput = filter;

    const delivery = document.getElementById('delivery');
    const toggle = () => {
        const on = delivery.value === 'delivery';
        document.getElementById('addressBox').hidden = !on;
        document.getElementById('address').required = on;
    };
    delivery.onchange = toggle;
    $$('.custom').forEach(c => c.onchange = total);

    // Ingat nama & no HP di perangkat pembeli
    $$('.remember').forEach(i => {
        try {
            if (!i.value) i.value = localStorage.getItem(i.name) || '';
            i.addEventListener('input', () => localStorage.setItem(i.name, i.value));
        } catch (e) {}
    });

    const submit = document.getElementById('submit');
    document.getElementById('order').onsubmit = (e) => {
        if (!total()) {
            e.preventDefault();
            alert('Pilih minimal 1 menu dulu ya.');
            return;
        }
        submit.disabled = true;
    };
    window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

    toggle();
    total();
    $$('.qty').forEach(i => i.closest('.product').classList.toggle('picked', +i.value > 0));
</script>
@endsection
