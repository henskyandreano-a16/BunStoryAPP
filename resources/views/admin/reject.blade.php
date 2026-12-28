@if ($order->payment_status === 'verifikasi' && $order->status !== 'dibatalkan')
    <form method="POST" action="{{ route('admin.order.reject', $order) }}" class="mt-3" onsubmit="return confirm('Tolak bukti pembayaran ini?')">
        @csrf
        <input name="reason" maxlength="200" class="input" placeholder="Alasan ditolak, contoh: nominal kurang" required>
        <button class="btn !bg-red-600 w-full">Tolak Bukti</button>
    </form>
@endif
