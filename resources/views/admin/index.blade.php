@extends('layout')
@section('width', 'max-w-6xl')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

@include('admin.header')

<div id="notice" class="card mb-4 !bg-amber-100 flex justify-between items-center" hidden>
    <b>Ada pesanan, chat, ulasan, atau bukti bayar baru!</b>
    <button class="btn" onclick="location.reload()">Muat Ulang</button>
</div>


@if ($tab === 'pesanan')
    <div class="flex flex-wrap gap-2 mb-3">
        @foreach (['aktif' => 'Perlu Diurus', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'semua' => 'Semua'] as $key => $label)
            <a href="{{ route('admin.index', ['filter' => $key]) }}" class="chip {{ $filter === $key ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
    <form method="GET" class="flex gap-2 mb-4">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <input name="q" value="{{ $q }}" class="flex-1 rounded-xl border border-pink-200 p-3" placeholder="Cari kode, nama, atau no. HP">
        <button class="btn">Cari</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($orders as $o)
            <div class="card">
                <div class="flex justify-between">
                    <b>{{ $o->code }}</b>
                    <span class="text-sm">{{ $o->created_at->timezone('Asia/Jakarta')->format('d/m H:i') }}</span>
                </div>
                <p>{{ $o->customer_name }} &middot; <a href="{{ $o->waLink() }}" target="_blank" rel="noopener" class="text-green-600 underline">WhatsApp {{ $o->phone }}</a></p>
                <p class="text-sm">{{ \App\Models\Order::DELIVERY[$o->delivery_method] }} {{ $o->address }}</p>
                <div class="my-2">
                    @foreach ($o->items as $i)
                        <div class="flex items-center gap-2 mb-1">
                            @if ($i->product?->image)
                                <img src="{{ asset($i->product->image) }}" alt="" class="w-10 h-10 rounded object-cover">
                            @endif
                            <span>{{ $i->qty }}x {{ $i->product_name }}</span>
                        </div>
                    @endforeach
                </div>
                @if ($o->custom)
                    <p class="text-sm">Custom: {{ implode(', ', $o->custom) }}</p>
                @endif
                @if ($o->note)
                    <p class="text-sm">Catatan: {{ $o->note }}</p>
                @endif
                <p class="font-bold text-lg text-pink-600">{{ $rp($o->total) }}</p>
                <p class="text-sm">
                    {{ \App\Models\Order::PAYMENT[$o->payment_method] }} &middot;
                    <b class="{{ $o->payment_status === 'lunas' ? 'text-green-600' : 'text-amber-600' }}">{{ \App\Models\Order::PAYMENT_STATUS[$o->payment_status] }}</b>
                </p>
                <p class="text-sm mb-3">Status: <b>{{ \App\Models\Order::STATUS[$o->status] }}</b></p>
                @include('admin.cancel-info', ['order' => $o])

                <div class="flex flex-wrap gap-2">
                    @if ($o->payment_proof)
                        <a href="{{ route('admin.order.proof', $o) }}" target="_blank" class="btn-light">Lihat Bukti</a>
                    @endif
                    @if ($o->payment_status !== 'lunas' && ($o->status !== 'dibatalkan' || $o->no_refund))
                        <form method="POST" action="{{ route('admin.order.update', $o) }}" onsubmit="return confirm('Uang sudah benar-benar diterima?')">
                            @csrf @method('PATCH')
                            <button class="btn !bg-green-600" name="payment_status" value="lunas">Tandai Lunas</button>
                        </form>
                    @endif
                    @if ($o->step() >= 0 && $o->step() < 3)
                        @php $next = \App\Models\Order::FLOW[$o->step() + 1]; @endphp
                        <form method="POST" action="{{ route('admin.order.update', $o) }}">
                            @csrf @method('PATCH')
                            <button class="btn" name="status" value="{{ $next }}">Ubah ke: {{ \App\Models\Order::STATUS[$next] }}</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.order.detail', $o) }}" class="btn-light">Chat &amp; Detail {{ $o->unread ? '('.$o->unread.' baru)' : '' }}</a>
                    <a href="{{ route('admin.receipt', $o) }}" target="_blank" class="btn-light">Cetak Struk</a>
                    @if ($o->step() >= 0 && $o->step() < 3)
                        <form method="POST" action="{{ route('admin.order.update', $o) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                            @csrf @method('PATCH')
                            <button class="underline text-red-600 py-2" name="status" value="dibatalkan">Batalkan</button>
                        </form>
                    @endif
                </div>
                @include('admin.reject', ['order' => $o])
            </div>
        @empty
            <p class="card md:col-span-2 text-center">Tidak ada pesanan di sini.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>

@elseif ($tab === 'menu')
    <div class="card mb-4">
        <h2 class="font-bold text-xl mb-2">Pilihan Custom Sando</h2>
        <form method="POST" action="{{ route('admin.option.store') }}" class="flex flex-wrap gap-2 mb-3">
            @csrf
            <input name="name" maxlength="50" class="flex-1 rounded-xl border border-pink-200 p-2" placeholder="Nama, contoh: Extra Keju" required>
            <input name="price" type="number" min="0" value="0" class="w-32 rounded-xl border border-pink-200 p-2" aria-label="Harga tambahan" required>
            <button class="btn">+ Tambah</button>
        </form>
        @foreach ($options as $option)
            <div class="flex flex-wrap gap-2 items-center border-t py-2">
                <form method="POST" action="{{ route('admin.option.update', $option) }}" class="flex flex-wrap gap-2 flex-1">
                    @csrf @method('PUT')
                    <input name="name" value="{{ $option->name }}" maxlength="50" class="flex-1 border rounded-lg p-2" required>
                    <input name="price" type="number" min="0" value="{{ $option->price }}" class="w-28 border rounded-lg p-2" required>
                    <button class="btn">Simpan</button>
                </form>
                <form method="POST" action="{{ route('admin.option.toggle', $option) }}">
                    @csrf @method('PATCH')
                    <button class="btn-light">{{ $option->is_available ? 'Tandai Habis' : 'Tersedia Lagi' }}</button>
                </form>
                <form method="POST" action="{{ route('admin.option.destroy', $option) }}" onsubmit="return confirm('Hapus pilihan ini?')">
                    @csrf @method('DELETE')
                    <button class="underline text-red-600">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>

    <datalist id="categories">
        <option value="Savory Sando"></option><option value="Fruit Sando"></option><option value="Bundling"></option>
    </datalist>

    <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data" class="card mb-4">
        @csrf
        <h2 class="font-bold text-xl mb-2">Tambah Menu Baru</h2>
        <div class="grid md:grid-cols-3 gap-x-3">
            <label>Kategori<input name="category" list="categories" class="input" required></label>
            <label>Nama Menu<input name="name" class="input" required></label>
            <label>Harga (Rp)<input name="price" type="number" min="0" class="input" required></label>
            <label class="md:col-span-2">Deskripsi singkat<input name="description" maxlength="200" class="input"></label>
            <label>Foto<input name="image" type="file" accept="image/*" class="input"></label>
        </div>
        <button class="btn">+ Tambah Menu</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        @foreach ($products as $p)
            <div class="card">
                <div class="flex gap-3 items-center mb-2">
                    @if ($p->image)
                        <img src="{{ asset($p->image) }}" alt="{{ $p->name }}" class="w-20 h-20 rounded-lg object-cover">
                    @else
                        <div class="w-20 h-20 rounded-lg bg-pink-100 text-xs flex items-center justify-center">Tanpa foto</div>
                    @endif
                    <div class="flex-1">
                        <b>{{ $p->name }}</b><br>{{ $rp($p->price) }}<br>
                        <span class="text-sm font-bold {{ $p->is_available ? 'text-green-600' : 'text-red-600' }}">{{ $p->is_available ? 'Tersedia' : 'Habis' }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.product.toggle', $p) }}">
                        @csrf @method('PATCH')
                        <button class="btn-light">{{ $p->is_available ? 'Tandai Habis' : 'Tersedia Lagi' }}</button>
                    </form>
                </div>
                <details>
                    <summary class="cursor-pointer text-pink-600 font-semibold">Edit menu</summary>
                    <form method="POST" action="{{ route('admin.product.update', $p) }}" enctype="multipart/form-data" class="mt-2">
                        @csrf @method('PUT')
                        <input name="category" list="categories" value="{{ $p->category }}" class="input" required>
                        <input name="name" value="{{ $p->name }}" class="input" required>
                        <input name="price" type="number" min="0" value="{{ $p->price }}" class="input" required>
                        <input name="description" maxlength="200" value="{{ $p->description }}" class="input" placeholder="Deskripsi">
                        <input name="image" type="file" accept="image/*" class="input">
                        <button class="btn">Simpan Perubahan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.product.destroy', $p) }}" onsubmit="return confirm('Hapus menu ini?')" class="mt-2">
                        @csrf @method('DELETE')
                        <button class="underline text-red-600">Hapus menu</button>
                    </form>
                </details>
            </div>
        @endforeach
    </div>

@elseif ($tab === 'ulasan')
    @forelse ($reviews as $r)
        <div class="card mb-3 {{ $r->is_hidden ? 'opacity-60' : '' }}">
            <b>{{ $r->customer->name }}</b> &middot; {{ \App\Models\Review::TYPES[$r->type] }}
            <span class="text-sm text-slate-500">{{ $r->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span>
            @if ($r->rating)
                <div class="text-amber-500">{{ str_repeat('★', $r->rating) }}</div>
            @endif
            <p class="break-words mb-2">{{ $r->body }}</p>
            @if ($r->photo)
                <a href="{{ route('reviews.photo', $r) }}" data-zoom class="inline-block mb-2">
                    <img src="{{ route('reviews.photo', $r) }}" alt="Foto dari {{ $r->customer->name }}" loading="lazy" class="max-h-56 rounded-xl">
                </a>
            @endif
            <form method="POST" action="{{ route('admin.review.reply', $r) }}">
                @csrf @method('PATCH')
                <textarea name="reply" maxlength="1000" class="input" placeholder="Tulis balasan...">{{ $r->reply }}</textarea>
                <button class="btn">Simpan Balasan</button>
            </form>
            @if ($r->type === 'ulasan')
                <form method="POST" action="{{ route('admin.review.toggle', $r) }}" class="mt-2">
                    @csrf @method('PATCH')
                    <button class="underline">{{ $r->is_hidden ? 'Tampilkan ke umum' : 'Sembunyikan dari umum' }}</button>
                </form>
            @endif
        </div>
    @empty
        <p class="card">Belum ada ulasan atau komplain.</p>
    @endforelse
    {{ $reviews->links() }}

    <details class="card mt-4">
        <summary class="cursor-pointer font-bold">Akun Pelanggan (reset password)</summary>
        <p class="text-sm my-2">Pastikan dulu yang meminta memang pemilik akunnya.</p>
        @foreach ($customers as $c)
            <form method="POST" action="{{ route('admin.customer.reset', $c) }}" class="flex justify-between border-t py-2"
                  onsubmit="return confirm('Reset password akun ini?')">
                @csrf
                <span>{{ $c->name }}</span>
                <button class="underline text-pink-600">Reset Password</button>
            </form>
        @endforeach
    </details>

@else
    <form method="POST" action="{{ route('admin.settings') }}" class="card mb-4">
        @csrf
        <h2 class="font-bold text-xl mb-2">Rekening &amp; Toko</h2>
        <label>Nama Bank<input name="bank" value="{{ old('bank', $toko['bank']) }}" class="input" placeholder="BCA" required></label>
        <label>Nomor Rekening<input name="rekening" inputmode="numeric" value="{{ old('rekening', $toko['rekening']) }}" class="input" required></label>
        <label>Atas Nama<input name="atas_nama" value="{{ old('atas_nama', $toko['atas_nama']) }}" class="input" required></label>
        <label>Status Toko
            <select name="is_open" class="input">
                <option value="1" @selected($toko['is_open'] === '1')>Buka (menerima pesanan)</option>
                <option value="0" @selected($toko['is_open'] === '0')>Tutup</option>
            </select>
        </label>
        <label>Pengumuman untuk pembeli (opsional)<input name="info" maxlength="200" value="{{ old('info', $toko['info']) }}" class="input" placeholder="Contoh: Pre-order tutup jam 17.00"></label>
        <label>Nomor WhatsApp Admin<input name="wa" type="tel" value="{{ old('wa', $toko['wa']) }}" class="input" required></label>
        <button class="btn">Simpan Pengaturan</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        @foreach (['logo' => 'Logo Usaha', 'qris' => 'QRIS Pembayaran'] as $type => $label)
            <form method="POST" action="{{ route('admin.image', $type) }}" enctype="multipart/form-data" class="card">
                @csrf
                <h2 class="font-bold text-xl mb-2">{{ $label }}</h2>
                @if ($url = \App\Support\Media::url($type))
                    <img src="{{ $url }}" alt="{{ $label }}" class="h-40 object-contain mb-2">
                @else
                    <p class="text-slate-500 mb-2">Belum ada gambar.</p>
                @endif
                <input type="file" name="file" accept="image/png,image/jpeg,image/webp" class="input" required>
                <button class="btn">Upload {{ $label }}</button>
            </form>
        @endforeach
    </div>
@endif
@endsection

@section('script')
<script>
    const notice = document.getElementById('notice');
    const start = {
        order: Number('{{ $state['order'] }}'),
        chat: Number('{{ $state['chat'] }}'),
        proof: Number('{{ $state['proof'] }}'),
        review: Number('{{ $state['review'] }}'),
    };

    setInterval(async () => {
        try {
            const res = await fetch('{{ route('admin.notif') }}', { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const now = await res.json();
            if (now.order > start.order || now.chat > start.chat || now.proof > start.proof || now.review > start.review) {
                notice.hidden = false;
                document.title = '(Baru!) Bun Story';
            }
        } catch (e) {}
    }, 8000);
</script>
@endsection
