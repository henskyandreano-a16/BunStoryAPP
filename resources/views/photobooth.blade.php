@extends('layout')

@section('content')
<a href="{{ route('home') }}" class="underline">&larr; Kembali ke Menu</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold">Foto Bareng BunStory</h1>
    <p>Pilih bingkai, pose, lalu simpan hasilnya.</p>
    <p class="text-sm text-slate-500">Foto tetap di HP Anda, kecuali Anda menekan "Kirim ke Admin" atau mempostingnya di ulasan.</p>
</div>

@if ($templates->isEmpty())
    <p class="card">Belum ada template. Tunggu admin BunStory menyiapkannya ya.</p>
@else
    <div id="pick">
        <h2 class="font-bold text-xl mb-2">1. Pilih Bingkai</h2>
        <div id="templates" class="flex gap-3 overflow-x-auto pb-3 mb-3"></div>
    </div>

    <h2 class="font-bold text-xl mb-2">2. Ambil Foto</h2>
    <div id="camera" class="card mb-4 text-center" hidden>
        <p id="progress" class="font-bold mb-2"></p>
        <div id="view" class="relative mx-auto overflow-hidden rounded-xl bg-black">
            <video id="video" playsinline muted autoplay class="w-full h-full object-cover"></video>
            <div id="countdown" class="absolute inset-0 flex items-center justify-center text-white text-8xl font-bold drop-shadow-lg"></div>
        </div>
        <div class="flex flex-wrap justify-center gap-2 mt-3">
            <button type="button" id="shoot" class="btn">Mulai Foto</button>
            <button type="button" id="flip" class="btn-light">Ganti Kamera</button>
            <button type="button" id="cancel" class="btn-light">Batal</button>
        </div>
    </div>

    <div id="start">
    <div class="grid grid-cols-2 gap-2 mb-4">
        <button type="button" id="open" class="btn">Buka Kamera</button>
        <label class="btn-light cursor-pointer">Pilih dari Galeri
            <input type="file" id="gallery" accept="image/*" multiple hidden>
        </label>
    </div>
    </div>
    <p id="message" class="card mb-4 !bg-amber-50" hidden></p>

    <div class="card text-center">
        <p id="status" class="font-semibold mb-2"></p>
        <canvas id="result" class="mx-auto max-w-full max-h-[75vh] rounded-lg cursor-pointer"></canvas>
        <input type="file" id="slotFile" accept="image/*" hidden>
        <div id="actions" hidden>
        <div class="flex flex-wrap justify-center gap-2 mt-3">
            <button type="button" id="download" class="btn">Simpan Foto</button>
            <button type="button" id="share" class="btn-light">Bagikan</button>
            <button type="button" id="again" class="btn-light">Foto Ulang</button>
        </div>
        <div class="border-t mt-3 pt-3">
            <input id="sender" maxlength="50" class="input" placeholder="Nama Anda (opsional)" aria-label="Nama Anda">
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" id="send" class="btn">Kirim ke Admin</button>
                <button type="button" id="post" class="btn-light">Posting ke Ulasan</button>
            </div>
            <p class="text-sm text-slate-500 mt-2">Kiriman ke admin hanya dilihat admin. Posting di ulasan tampil untuk umum.</p>
        </div>
        </div>
    </div>
@endif
@endsection

@section('script')
@if ($templates->isNotEmpty())
@include('booth-draw')
<script>
    const templates = @json($templates);
    const $ = (id) => document.getElementById(id);
    let current = templates[0];
    let photos = [];
    let stream = null;
    let facing = 'user';
    let session = 0; // naik setiap kamera ditutup, untuk membatalkan hitung mundur

    const slots = () => LAYOUTS[current.layout].slots;
    const render = () => drawBooth($('result'), current, photos);
    const say = (text) => { $('message').textContent = text; $('message').hidden = !text; };

    const filled = () => slots().filter((_, i) => photos[i]).length;
    const complete = () => filled() === slots().length;

    function update() {
        const left = slots().length - filled();
        $('actions').hidden = left > 0;
        $('send').disabled = false;
        $('send').textContent = 'Kirim ke Admin';
        $('status').textContent = left
            ? `Ketuk kotak untuk mengisi foto (kurang ${left})`
            : 'Ketuk salah satu kotak kalau mau mengganti fotonya';
    }

    templates.forEach((t) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'card shrink-0 w-32 !p-2 text-sm font-semibold';
        const canvas = document.createElement('canvas');
        canvas.className = 'w-full h-40 object-contain mb-1';
        button.append(canvas, t.name);
        button.onclick = () => select(t, button);
        $('templates').appendChild(button);
        drawBooth(canvas, t);
    });

    function select(t, button) {
        current = t;
        photos = [];
        closeCamera();
        update();
        [...$('templates').children].forEach(b => b.classList.toggle('!border-pink-500', b === button));
        render();
    }

    function closeCamera() {
        session++;
        stream?.getTracks().forEach(track => track.stop());
        stream = null;
        $('camera').hidden = true;
        $('start').hidden = false;
        $('countdown').textContent = '';
        $('shoot').disabled = $('flip').disabled = false;
    }

    async function openCamera() {
        say('');
        closeCamera();
        const mine = session;
        if (!navigator.mediaDevices?.getUserMedia) {
            return say('Kamera tidak bisa dibuka di browser ini. Pakai "Pilih dari Galeri" ya.');
        }
        try {
            const media = await navigator.mediaDevices.getUserMedia({ video: { facingMode: facing, width: { ideal: 1920 }, height: { ideal: 1080 } }, audio: false });
            if (mine !== session) return media.getTracks().forEach(track => track.stop());
            stream = media;
        } catch (e) {
            return say('Izin kamera ditolak atau kamera tidak ada. Izinkan kamera, atau pakai "Pilih dari Galeri".');
        }
        if (complete()) photos = []; // foto ulang dari awal
        render();
        update();
        $('actions').hidden = true;
        $('start').hidden = true;
        $('camera').hidden = false;

        // Kotak pratinjau sama bentuknya dengan kotak di bingkai
        const [, , w, h] = slots()[0];
        $('view').style.aspectRatio = `${w} / ${h}`;
        $('view').style.width = `min(100%, ${60 * w / h}vh)`;
        $('video').style.transform = facing === 'user' ? 'scaleX(-1)' : '';
        $('video').srcObject = stream;
        $('progress').textContent = `Siapkan pose untuk ${slots().length} foto`;
    }

    // Ambil persis bagian yang terlihat di pratinjau
    function capture() {
        const video = $('video');
        const [, , w, h] = slots()[0];
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        if (facing === 'user') { ctx.translate(w, 0); ctx.scale(-1, 1); }
        const scale = Math.max(w / video.videoWidth, h / video.videoHeight);
        const sw = w / scale, sh = h / scale;
        ctx.drawImage(video, (video.videoWidth - sw) / 2, (video.videoHeight - sh) / 2, sw, sh, 0, 0, w, h);
        return canvas;
    }

    const wait = (ms) => new Promise(resolve => setTimeout(resolve, ms));

    $('shoot').onclick = async () => {
        const mine = session;
        if (!$('video').videoWidth) return;
        $('shoot').disabled = $('flip').disabled = true;
        // Hanya isi kotak yang masih kosong
        for (let i = 0; i < slots().length; i++) {
            if (photos[i]) continue;
            $('progress').textContent = `Foto ${i + 1} dari ${slots().length}`;
            for (let n = 3; n > 0; n--) {
                $('countdown').textContent = n;
                await wait(1000);
                if (mine !== session) return;
            }
            $('countdown').textContent = '';
            photos[i] = capture();
            await render();
            await wait(700);
            if (mine !== session) return;
        }
        done();
    };

    function done() {
        closeCamera();
        update();
        say('');
        $('result').scrollIntoView({ behavior: 'smooth' });
    }

    $('open').onclick = openCamera;
    $('again').onclick = openCamera;
    $('cancel').onclick = () => { closeCamera(); render(); update(); };
    $('flip').onclick = () => { facing = facing === 'user' ? 'environment' : 'user'; openCamera(); };

    const readPhoto = (file) => loadImage(URL.createObjectURL(file));

    // Satu file untuk satu kotak, tidak digandakan
    $('gallery').onchange = async (e) => {
        const files = [...e.target.files];
        e.target.value = '';
        if (!files.length) return;
        say('');
        if (complete()) photos = [];
        const empty = slots().map((_, i) => i).filter(i => !photos[i]);
        const loaded = (await Promise.all(files.slice(0, empty.length).map(readPhoto))).filter(Boolean);
        if (!loaded.length) return say('Foto tidak bisa dibaca. Coba foto JPG atau PNG.');
        loaded.forEach((img, i) => photos[empty[i]] = img);
        await render();
        update();
    };

    // Ketuk kotak di bingkai untuk mengisi atau mengganti fotonya
    let target = 0;
    $('result').onclick = (e) => {
        if (stream) return;
        const box = $('result').getBoundingClientRect();
        const x = (e.clientX - box.left) * $('result').width / box.width;
        const y = (e.clientY - box.top) * $('result').height / box.height;
        const i = slots().findIndex(([sx, sy, w, h]) => x >= sx && x <= sx + w && y >= sy && y <= sy + h);
        if (i < 0) return;
        target = i;
        $('slotFile').click();
    };

    $('slotFile').onchange = async (e) => {
        const file = e.target.files[0];
        e.target.value = '';
        if (!file) return;
        say('');
        const img = await readPhoto(file);
        if (!img) return say('Foto tidak bisa dibaca. Coba foto JPG atau PNG.');
        photos[target] = img;
        await render();
        update();
    };

    const toBlob = () => new Promise(resolve => $('result').toBlob(resolve, 'image/png'));

    async function download() {
        const link = document.createElement('a');
        link.href = URL.createObjectURL(await toBlob());
        link.download = 'bunstory-foto.png';
        link.click();
        setTimeout(() => URL.revokeObjectURL(link.href), 10000);
    }
    $('download').onclick = download;

    $('share').onclick = async () => {
        const file = new File([await toBlob()], 'bunstory-foto.png', { type: 'image/png' });
        if (!navigator.canShare?.({ files: [file] })) return download();
        try { await navigator.share({ files: [file], title: 'Foto bareng BunStory' }); } catch (e) {}
    };

    const toJpeg = () => new Promise(resolve => $('result').toBlob(resolve, 'image/jpeg', 0.9));

    $('send').onclick = async () => {
        $('send').disabled = true;
        $('send').textContent = 'Mengirim...';
        const form = new FormData();
        form.append('photo', await toJpeg(), 'photobooth.jpg');
        form.append('name', $('sender').value);
        try {
            const res = await fetch('{{ route('photobooth.send') }}', { method: 'POST', body: form, headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' } });
            if (!res.ok) throw res.status;
            $('send').textContent = '\u2713 Terkirim';
            say('Foto sudah terkirim ke admin BunStory. Terima kasih!');
        } catch (status) {
            $('send').disabled = false;
            $('send').textContent = 'Kirim ke Admin';
            say(status === 429 ? 'Terlalu sering mengirim. Coba lagi 1 menit lagi.' : status === 419 ? 'Halaman sudah kedaluwarsa. Simpan fotonya dulu, lalu muat ulang.' : 'Foto gagal dikirim. Cek koneksi lalu coba lagi.');
        }
    };

    // Foto dititipkan di browser, lalu otomatis terpasang di form ulasan
    $('post').onclick = () => {
        try {
            sessionStorage.setItem('boothPhoto', $('result').toDataURL('image/jpeg', 0.85));
        } catch (e) {
            return say('Browser ini tidak bisa memindahkan foto. Simpan dulu, lalu tambahkan di halaman ulasan.');
        }
        location.href = '{{ route('reviews') }}';
    };

    window.addEventListener('pagehide', closeCamera);
    select(current, $('templates').firstChild);
</script>
@endif
@endsection
