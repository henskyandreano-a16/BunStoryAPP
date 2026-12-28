<footer class="text-center text-sm text-slate-500 px-4 pt-4 {{ request()->routeIs('home') ? 'pb-32' : 'pb-8' }}">
    @include('sando', ['class' => 'w-12 h-12 mx-auto float'])
    <b class="block text-pink-600 text-base">Bun Story</b>
    <p>Nikmat Sando &amp; Daging Segar Dalam Sekali Klik</p>
    <p class="mt-2">
        <a href="{{ route('home') }}" class="underline">Menu</a> &middot;
        <a href="{{ route('reviews') }}" class="underline">Ulasan</a> &middot;
        <a href="{{ route('photobooth') }}" class="underline">Photobooth</a> &middot;
        <a href="{{ \App\Models\Setting::waUrl('Halo Bun Story, saya mau bertanya.') }}" target="_blank" rel="noopener" class="underline">WhatsApp</a>
    </p>
</footer>
