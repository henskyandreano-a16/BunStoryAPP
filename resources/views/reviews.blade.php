@extends('layout')

@section('content')
<a href="{{ route('home') }}" class="underline">&larr; Kembali ke Menu</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold">Ulasan &amp; Saran</h1>
    <p>Rata-rata: <b class="text-pink-600">{{ $average ?: '-' }} / 5</b> dari {{ $reviews->total() }} ulasan</p>
</div>

<div id="boothNotice" class="card mb-4 !bg-amber-50" hidden>
    <b>Foto photobooth Anda siap diposting.</b>
    <p class="text-sm">{{ $customer ? 'Sudah terpasang di form. Tulis komentar lalu tekan Kirim.' : 'Masuk atau daftar dulu, fotonya akan otomatis terpasang.' }}</p>
</div>

@if ($customer)
    <form method="POST" action="{{ route('reviews.store') }}" enctype="multipart/form-data" class="card mb-4">
        @csrf
        <div class="flex justify-between mb-2">
            <b>Masuk sebagai {{ $customer->name }}</b>
            <button form="logout" class="underline">Keluar</button>
        </div>
        <label>Jenis
            <select name="type" id="type" class="input">
                @foreach (\App\Models\Review::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label id="ratingBox">Bintang
            <select name="rating" class="input">
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected((int) old('rating', 5) === $i)>{{ str_repeat('★', $i) }}</option>
                @endfor
            </select>
        </label>
        <textarea name="body" maxlength="1000" rows="4" class="input" placeholder="Tulis di sini..." required>{{ old('body') }}</textarea>
        <label>Tambah Foto (opsional)<input type="file" name="photo" id="photo" accept="image/*" class="input"></label>
        <div id="photoBox" class="mb-3" hidden>
            <img id="photoPreview" alt="Pratinjau foto" class="max-h-48 rounded-xl mb-1">
            <button type="button" id="photoRemove" class="underline text-red-600">Hapus foto</button>
        </div>
        <p class="text-sm mb-2">Ulasan tampil untuk umum. Kritik, saran, dan komplain hanya dilihat admin dan Anda.</p>
        <button class="btn w-full">Kirim</button>
    </form>
    <form id="logout" method="POST" action="{{ route('customer.logout') }}">@csrf</form>
@else
    <div class="card mb-4">
        <p class="mb-3">Masuk dulu untuk memberi ulasan, kritik, saran, atau komplain.</p>
        <form method="POST" action="{{ route('customer.login') }}">
            @csrf
            <input name="name" class="input" placeholder="Nama" value="{{ old('name') }}" required>
            <input name="password" type="password" class="input" placeholder="Password" required>
            <button class="btn w-full">Masuk</button>
        </form>
        <details class="mt-3">
            <summary class="cursor-pointer text-pink-600 font-bold">Belum punya akun? Daftar</summary>
            <form method="POST" action="{{ route('customer.register') }}" class="mt-2">
                @csrf
                <input name="name" minlength="3" maxlength="50" class="input" placeholder="Nama (akan tampil di ulasan)" required>
                <input name="password" type="password" minlength="6" class="input" placeholder="Password (minimal 6 karakter)" required>
                <input name="password_confirmation" type="password" class="input" placeholder="Ulangi password" required>
                @include('question-fields')
                <button class="btn w-full">Daftar</button>
            </form>
        </details>
        <details class="mt-3">
            <summary class="cursor-pointer text-pink-600 font-bold">Lupa password?</summary>
            <form method="POST" action="{{ route('customer.reset') }}" class="mt-2">
                @csrf
                <input name="name" class="input" placeholder="Nama akun" required>
                @include('question-fields')
                <input name="password" type="password" minlength="6" class="input" placeholder="Password baru" required>
                <input name="password_confirmation" type="password" class="input" placeholder="Ulangi password baru" required>
                <button class="btn w-full">Ganti Password</button>
            </form>
            <p class="text-sm mt-2">Lupa jawabannya? <a class="text-green-600 underline" target="_blank" rel="noopener"
                href="{{ \App\Models\Setting::waUrl('Halo Admin, saya lupa password akun ulasan Bun Story.') }}">Minta admin reset lewat WhatsApp</a></p>
        </details>
    </div>
@endif

@if ($customer)
    <details class="card mb-4" @if (! $customer->security_question) open @endif>
        <summary class="cursor-pointer font-bold">Pengaman lupa password</summary>
        <form method="POST" action="{{ route('customer.question') }}" class="mt-2">
            @csrf
            <input name="current_password" type="password" class="input" placeholder="Password Anda sekarang" required>
            @include('question-fields')
            <button class="btn-light w-full">Simpan</button>
        </form>
    </details>
@endif

@include('wa-help')

@if ($private->isNotEmpty())
    <h2 class="font-bold text-xl mb-2">Kiriman Pribadi Saya</h2>
    @foreach ($private as $r)
        @include('review-item', ['r' => $r])
    @endforeach
@endif

<h2 class="font-bold text-xl mb-2">Kata Pelanggan</h2>
@forelse ($reviews as $r)
    @include('review-item', ['r' => $r])
@empty
    <p class="card">Belum ada ulasan.</p>
@endforelse
{{ $reviews->links() }}
@endsection

@section('script')
<script>
    const type = document.getElementById('type');
    if (type) {
        const toggle = () => document.getElementById('ratingBox').hidden = type.value !== 'ulasan';
        type.onchange = toggle;
        toggle();
    }

    // Foto dari HP diperkecil dulu supaya cepat dan tidak ditolak server
    const photo = document.getElementById('photo');
    if (photo) {
        const box = document.getElementById('photoBox');
        const send = photo.form.querySelector('button.btn');
        photo.onchange = () => {
            const file = photo.files[0];
            box.hidden = !file;
            if (!file) return;
            const img = new Image();
            send.disabled = true;
            img.onload = () => {
                const scale = Math.min(1, 1280 / Math.max(img.width, img.height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob(blob => {
                    try {
                        const data = new DataTransfer();
                        data.items.add(new File([blob], 'foto.jpg', { type: 'image/jpeg' }));
                        photo.files = data.files;
                    } catch (e) {} // browser lama: kirim file asli
                    send.disabled = false;
                }, 'image/jpeg', 0.85);
            };
            img.onerror = () => { send.disabled = false; box.hidden = true; };
            img.src = document.getElementById('photoPreview').src = URL.createObjectURL(file);
        };
        document.getElementById('photoRemove').onclick = () => { photo.value = ''; box.hidden = true; forgetBooth(); };
        photo.addEventListener('change', (e) => { if (e.isTrusted) forgetBooth(); });
    }

    // Foto kiriman dari photobooth
    function forgetBooth() {
        try { sessionStorage.removeItem('boothPhoto'); } catch (e) {}
        document.getElementById('boothNotice').hidden = true;
    }

    @if (session('success') === 'Terima kasih, sudah terkirim!')
        forgetBooth();
    @endif

    (async () => {
        let saved = null;
        try { saved = sessionStorage.getItem('boothPhoto'); } catch (e) {}
        if (!saved) return;
        document.getElementById('boothNotice').hidden = false;
        if (!photo) return;
        try {
            const blob = await (await fetch(saved)).blob();
            const data = new DataTransfer();
            data.items.add(new File([blob], 'photobooth.jpg', { type: 'image/jpeg' }));
            photo.files = data.files;
            photo.dispatchEvent(new Event('change'));
        } catch (e) {}
    })();
</script>
@endsection
