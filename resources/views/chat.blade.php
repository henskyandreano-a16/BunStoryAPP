<div class="card mb-4" id="chat" data-url="{{ $url }}" data-me="{{ $me }}">
    <h2 class="font-bold text-xl mb-2">{{ $title }}</h2>
    <div id="chat-list" class="h-64 overflow-y-auto bg-pink-50 rounded-xl p-3 mb-2"></div>
    <p id="chat-closed" class="text-center text-sm text-slate-500" @if (! $order->chatClosed()) hidden @endif>
        Pesanan selesai, chat ditutup.
        @if ($me === 'pembeli')
            <a href="{{ route('reviews') }}" class="text-pink-600 underline font-bold">Beri ulasan atau komplain</a>
        @endif
    </p>
    <form id="chat-form" class="{{ $order->chatClosed() ? 'hidden' : 'flex' }} gap-2">
        @csrf
        <input name="body" maxlength="1000" autocomplete="off" class="flex-1 rounded-xl border border-pink-200 p-3" placeholder="Tulis pesan..." required>
        <button class="btn">Kirim</button>
    </form>
    <p id="chat-error" class="text-red-600 text-sm"></p>
</div>
<script>
(() => {
    const box = document.getElementById('chat');
    const list = document.getElementById('chat-list');
    const form = document.getElementById('chat-form');
    const error = document.getElementById('chat-error');
    let count = -1;

    function render(data) {
        document.querySelectorAll('[data-status]').forEach(e => e.textContent = data.status);
        document.querySelectorAll('[data-payment]').forEach(e => e.textContent = data.payment_status);
        document.querySelectorAll('[data-waiting]').forEach(e => e.hidden = data.payment_key !== 'verifikasi');
        document.querySelectorAll('[data-rejected]').forEach(e => e.hidden = data.payment_key !== 'ditolak');
        document.querySelectorAll('[data-reason]').forEach(e => e.textContent = data.reject_reason || '');
        document.querySelectorAll('[data-paycard]').forEach(e => e.hidden = data.payment_key === 'lunas');
        document.querySelectorAll('[data-cancel]').forEach(e => e.hidden = !data.can_cancel);
        document.querySelectorAll('[data-norefund]').forEach(e => {
            e.hidden = !data.no_refund;
            e.querySelector('input').required = data.no_refund;
        });
        document.getElementById('chat-closed').hidden = !data.chat_closed;
        form.classList.toggle('hidden', data.chat_closed);
        form.classList.toggle('flex', !data.chat_closed);
        document.querySelectorAll('[data-step]').forEach(e => e.classList.toggle('on', +e.dataset.step <= data.step));
        if (data.messages.length === count) return;
        count = data.messages.length;
        list.textContent = count ? '' : 'Belum ada pesan.';
        data.messages.forEach(m => {
            const mine = m.sender === box.dataset.me;
            const bubble = document.createElement('div');
            bubble.className = 'w-fit max-w-[80%] rounded-xl px-3 py-2 mb-2 break-words ' + (mine ? 'ml-auto bg-pink-500 text-white' : 'bg-white');
            bubble.textContent = m.body;
            const time = document.createElement('div');
            time.className = 'text-xs opacity-70';
            time.textContent = (mine ? 'Anda' : (m.sender === 'admin' ? 'Admin' : 'Pembeli')) + ' - ' + m.time;
            bubble.appendChild(time);
            list.appendChild(bubble);
        });
        list.scrollTop = list.scrollHeight;
    }

    async function request(options = {}) {
        try {
            const res = await fetch(box.dataset.url, { ...options, headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error();
            render(await res.json());
            error.textContent = '';
            return true;
        } catch {
            error.textContent = 'Gagal terhubung. Muat ulang halaman lalu coba lagi.';
            return false;
        }
    }

    form.onsubmit = async (e) => {
        e.preventDefault();
        if (await request({ method: 'POST', body: new FormData(form) })) form.body.value = '';
    };

    request();
    setInterval(request, 5000);
})();
</script>
