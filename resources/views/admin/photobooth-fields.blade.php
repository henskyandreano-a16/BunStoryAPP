<label>Nama Template<input name="name" maxlength="50" value="{{ $t?->name }}" class="input" required></label>
<label>Layout
    <select name="layout" class="input">
        @foreach (\App\Models\PhotoTemplate::LAYOUTS as $key => $label)
            <option value="{{ $key }}" @selected($t?->layout === $key)>{{ $label }}</option>
        @endforeach
    </select>
</label>
<div class="flex gap-4 mb-3">
    <label>Warna Latar<input type="color" name="bg_color" value="{{ $t?->bg_color ?? '#f9a8d4' }}" class="block w-20 h-10"></label>
    <label>Warna Tulisan<input type="color" name="text_color" value="{{ $t?->text_color ?? '#831843' }}" class="block w-20 h-10"></label>
</div>
<label>Tulisan Bawah (opsional)<input name="caption" maxlength="40" value="{{ $t?->caption }}" class="input"></label>
<label>Bingkai PNG (opsional)<input type="file" name="frame" accept="image/png,image/webp" class="input"></label>
<button type="button" class="guide underline text-pink-600 text-sm block mb-3">Unduh panduan bingkai</button>
