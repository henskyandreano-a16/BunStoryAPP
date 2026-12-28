{{-- Link ber-atribut data-zoom membuka foto di halaman yang sama --}}
<dialog id="zoom" class="bg-transparent p-0 m-auto max-w-[95vw] max-h-[95vh] text-center backdrop:bg-black/80">
    <img id="zoomImage" alt="" class="mx-auto max-w-[95vw] max-h-[82vh] rounded-xl">
    <button type="button" id="zoomClose" class="btn mt-3">Tutup</button>
</dialog>
<script>
    (() => {
        const zoom = document.getElementById('zoom');
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[data-zoom]');
            if (!link || !zoom.showModal) return;
            e.preventDefault();
            const image = document.getElementById('zoomImage');
            image.src = link.href;
            image.alt = link.querySelector('img')?.alt || 'Foto';
            zoom.showModal();
        });
        document.getElementById('zoomClose').onclick = () => zoom.close();
        zoom.addEventListener('click', (e) => { if (e.target === zoom) zoom.close(); });
    })();
</script>
