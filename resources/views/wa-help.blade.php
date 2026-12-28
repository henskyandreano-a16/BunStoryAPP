<div class="card my-4 !bg-green-50">
    <b>Komplain berlanjut soal makanan atau aplikasi?</b>
    <p class="text-sm mb-2">Hubungi WhatsApp admin: {{ \App\Models\Setting::toko()['wa'] }}</p>
    <a href="{{ \App\Models\Setting::waUrl('Halo Admin Bun Story, saya butuh bantuan' . (isset($order) ? " untuk pesanan {$order->code}" : '') . '.') }}"
       target="_blank" rel="noopener" class="btn !bg-green-600 w-full">Chat WhatsApp Admin</a>
</div>
