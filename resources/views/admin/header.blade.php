<div class="card flex flex-wrap gap-3 justify-between items-center mb-4">
    <div class="flex items-center gap-3">
        @if ($logo = \App\Support\Media::url('logo'))
            <img src="{{ $logo }}" alt="Logo" class="w-14 h-14 rounded-full object-cover border">
        @endif
        <div>
            <h1 class="text-2xl font-bold">Bun Story - Admin</h1>
            <span class="text-sm">
                Hari ini: <b>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</b>
                &middot; {{ \App\Models\Setting::toko()['is_open'] === '1' ? 'Toko Buka' : 'Toko Tutup' }}
            </span>
        </div>
    </div>
    <div class="flex gap-2 items-center">
        <a href="{{ route('home') }}" class="btn-light" target="_blank">Lihat Toko</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="underline">Keluar</button></form>
    </div>
</div>

<nav class="flex gap-2 overflow-x-auto mb-4">
    <a href="{{ route('admin.index') }}" class="chip {{ $tab === 'pesanan' ? 'on' : '' }}">Pesanan</a>
    <a href="{{ route('admin.index', ['tab' => 'menu']) }}" class="chip {{ $tab === 'menu' ? 'on' : '' }}">Menu &amp; Custom</a>
    <a href="{{ route('admin.closing') }}" class="chip {{ $tab === 'closing' ? 'on' : '' }}">Closing Harian</a>
    <a href="{{ route('admin.index', ['tab' => 'ulasan']) }}" class="chip {{ $tab === 'ulasan' ? 'on' : '' }}">Ulasan &amp; Komplain</a>
    <a href="{{ route('admin.photobooth') }}" class="chip {{ $tab === 'photobooth' ? 'on' : '' }}">Photobooth</a>
    <a href="{{ route('admin.index', ['tab' => 'pengaturan']) }}" class="chip {{ $tab === 'pengaturan' ? 'on' : '' }}">Pengaturan</a>
</nav>
