<script>
// Dipakai photobooth pembeli dan pratinjau di admin, supaya hasilnya sama persis
const LAYOUTS = {
    satu: { w: 1080, h: 1350, slots: [[60, 60, 960, 1080]] },
    strip: { w: 720, h: 1920, slots: [[40, 40, 640, 480], [40, 560, 640, 480], [40, 1080, 640, 480]] },
    kotak: { w: 1200, h: 1600, slots: [[40, 40, 540, 675], [620, 40, 540, 675], [40, 755, 540, 675], [620, 755, 540, 675]] },
};

const images = {};
function loadImage(src) {
    return images[src] ??= new Promise((resolve) => {
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => resolve(null);
        img.src = src;
    });
}

// Potong tengah supaya foto memenuhi kotak tanpa gepeng
function cover(ctx, img, x, y, w, h) {
    const scale = Math.max(w / img.width, h / img.height);
    const sw = w / scale, sh = h / scale;
    ctx.drawImage(img, (img.width - sw) / 2, (img.height - sh) / 2, sw, sh, x, y, w, h);
}

async function drawBooth(canvas, t, photos = []) {
    const layout = LAYOUTS[t.layout];
    const frame = t.frame ? await loadImage(t.frame) : null;
    try { await document.fonts.load('700 60px Fredoka'); } catch (e) {}

    canvas.width = layout.w;
    canvas.height = layout.h;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = t.bg;
    ctx.fillRect(0, 0, layout.w, layout.h);

    layout.slots.forEach(([x, y, w, h], i) => {
        if (photos[i]) return cover(ctx, photos[i], x, y, w, h);
        ctx.fillStyle = 'rgba(255,255,255,.75)';
        ctx.fillRect(x, y, w, h);
        ctx.fillStyle = '#94a3b8';
        ctx.font = '700 80px Fredoka, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Foto ' + (i + 1), x + w / 2, y + h / 2);
    });

    const last = layout.slots[layout.slots.length - 1];
    const top = last[1] + last[3];
    const middle = top + (layout.h - top) / 2;
    ctx.fillStyle = t.text;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.font = '700 72px Fredoka, sans-serif';
    ctx.fillText('Bun Story', layout.w / 2, middle - (t.caption ? 30 : 0), layout.w - 80);
    if (t.caption) {
        ctx.font = '600 36px Fredoka, sans-serif';
        ctx.fillText(t.caption, layout.w / 2, middle + 40, layout.w - 80);
    }

    // Bingkai PNG ditaruh paling atas
    if (frame) ctx.drawImage(frame, 0, 0, layout.w, layout.h);
}
</script>
