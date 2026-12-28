<a href="{{ route('order.show', $o) }}" class="card flex justify-between items-center mb-3">
    <div>
        <b class="text-pink-600">{{ $o->code }}</b>
        <div class="text-sm text-slate-500">{{ $o->created_at->timezone('Asia/Jakarta')->format('d/m H:i') }} &middot; Rp {{ number_format($o->total, 0, ',', '.') }}</div>
    </div>
    <span class="rounded-full px-3 py-1 text-sm font-bold {{ ['selesai' => 'bg-green-100 text-green-700', 'dibatalkan' => 'bg-red-100 text-red-700'][$o->status] ?? 'bg-amber-100 text-amber-700' }}">
        {{ \App\Models\Order::STATUS[$o->status] }}
    </span>
</a>
