<div class="card mb-3">
    <div class="flex justify-between">
        <b>{{ $r->customer->name }}</b>
        <span class="text-sm text-slate-500">{{ $r->created_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</span>
    </div>
    @if ($r->rating)
        <div class="text-amber-500">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</div>
    @else
        <div class="text-sm text-pink-600">{{ \App\Models\Review::TYPES[$r->type] }}</div>
    @endif
    <p class="break-words">{{ $r->body }}</p>
    @if ($r->photo)
        <a href="{{ route('reviews.photo', $r) }}" data-zoom>
            <img src="{{ route('reviews.photo', $r) }}" alt="Foto dari {{ $r->customer->name }}" loading="lazy" class="mt-2 max-h-48 rounded-xl">
        </a>
    @endif
    @if ($r->reply)
        <div class="rounded-xl bg-pink-50 p-3 mt-2"><b>Balasan Admin:</b> {{ $r->reply }}</div>
    @endif
</div>
