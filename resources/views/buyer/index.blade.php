<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bun Story — Nikmat Sando &amp; Daging Segar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFF5F8; }
        .font-brand { font-family: 'Fredoka', sans-serif; }
    </style>
</head>
<body class="pb-32">
    <div class="max-w-lg mx-auto bg-white min-h-screen shadow-xl border-x border-pink-100">
        
        <!-- Header Brand Bun Story -->
        <div class="bg-gradient-to-br from-[#FF8FA3] via-[#F472B6] to-[#EC4899] text-white p-6 rounded-b-3xl shadow-md relative overflow-hidden">
            <div class="flex items-center space-x-4 relative z-10">
                <!-- Logo Vektor Kelinci Bun Story -->
             <div class="w-16 h-16 bg-white rounded-full p-1 shadow-md flex-shrink-0 border-2 border-pink-200 overflow-hidden flex items-center justify-center">
    <img src="{{ asset('images/logo-bunny-sando.png') }}" alt="Logo Bun Story" class="w-full h-full object-cover">
</div>
                <div>
                    <span class="inline-block bg-white/25 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full mb-1">
                        Artisan Japanese Sando
                    </span>
                    <h1 class="font-brand text-2xl font-bold tracking-wide">Bun Story</h1>
                    <p class="text-xs text-pink-50">Nikmat Sando &amp; Daging Segar Dalam Sekali Klik</p>
                </div>
            </div>
        </div>

        <!-- Notifikasi Sukses & Pelacakan Pesanan Real-Time -->
        @if(session('success'))
            <div class="m-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-sm space-y-3">
                <div class="flex items-start space-x-2">
                    <span class="text-lg">✅</span>
                    <div>
                        <p class="font-bold text-sm">Pesanan Diterima oleh Dapur Bun Story!</p>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
                <div class="bg-white p-3 rounded-xl border border-emerald-100">
                    <p class="text-[11px] font-semibold text-gray-500 uppercase mb-2">Status Pelacakan Pesanan</p>
                    <div class="flex items-center justify-between text-xs font-medium">
                        <span class="text-pink-600 font-bold">1. Pesanan Masuk</span>
                        <span class="text-gray-300">──</span>
                        <span class="text-amber-600">2. Sedang Dirakit</span>
                        <span class="text-gray-300">──</span>
                        <span class="text-gray-400">3. Siap / Diantar</span>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="m-4 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <!-- Kolom Pencarian Menu -->
        <div class="px-4 pt-5">
            <div class="relative">
                <input type="text" id="searchMenu" onkeyup="filterMenu()" placeholder="Cari Katsu Sando, Fruit Sando, atau Bundling..."
                    class="w-full bg-pink-50/70 border border-pink-200 rounded-2xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400">
                <span class="absolute left-3.5 top-2.5 text-pink-400">🔍</span>
            </div>
        </div>

        <form action="{{ route('order.store') }}" method="POST" id="orderForm" class="p-4 space-y-6">
            @csrf

            <!-- Bagian 1: Katalog Sando -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-brand font-bold text-gray-800 text-lg">1. Katalog Sando &amp; Menu</h2>
                    <span class="text-xs text-pink-600 font-semibold">Fresh Made to Order</span>
                </div>

                <div class="space-y-3" id="menuContainer">
                    @forelse($products as $product)
                    <div class="menu-item flex items-center justify-between bg-white border border-pink-100 hover:border-pink-300 p-3 rounded-2xl shadow-sm transition"
                         data-name="{{ strtolower($product->name) }}">
                        <div class="flex items-center space-x-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-xl border border-pink-100">
                            @else
                                <div class="w-16 h-16 bg-pink-50 rounded-xl flex items-center justify-center text-2xl border border-pink-100">🥪</div>
                            @endif
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm">{{ $product->name }}</h3>
                                <p class="text-pink-600 font-bold text-sm mt-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <span class="inline-block text-[10px] bg-pink-50 text-pink-600 px-2 py-0.5 rounded-full mt-1">Roti Shokupan Lembut</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1.5">
                            <button type="button" onclick="changeQty({{ $product->id }}, -1)" class="w-7 h-7 rounded-lg bg-pink-100 text-pink-700 font-bold hover:bg-pink-200">-</button>
                            <input type="number" id="qty_{{ $product->id }}" name="quantities[{{ $product->id }}]" value="0" min="0"
                                data-price="{{ $product->price }}" onchange="calculateTotal()"
                                class="qty-input w-10 text-center font-bold text-sm text-gray-800 bg-transparent focus:outline-none">
                            <button type="button" onclick="changeQty({{ $product->id }}, 1)" class="w-7 h-7 rounded-lg bg-pink-500 text-white font-bold hover:bg-pink-600">+</button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 bg-pink-50/50 rounded-2xl border border-dashed border-pink-200">
                        <p class="text-sm text-gray-500">Menu Sando belum di-upload oleh Admin.</p>
                        <a href="{{ route('admin.dashboard') }}" class="text-xs text-pink-600 font-semibold underline mt-1 inline-block">Buka Dashboard Admin</a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Bagian 2: Custom Sando Creator -->
            <div class="bg-pink-50/60 p-4 rounded-2xl border border-pink-100 space-y-3">
                <h2 class="font-brand font-bold text-gray-800 text-base">2. Custom Sando Creator (Opsional)</h2>
                <p class="text-xs text-gray-500">Sesuaikan racikan sandwich sando sesuai selera Anda:</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <label class="flex items-center space-x-2 bg-white p-2.5 rounded-xl border border-pink-100 cursor-pointer">
                        <input type="checkbox" name="custom_options[]" value="Extra Daging Tebal" class="accent-pink-500 rounded">
                        <span>🥩 Extra Daging</span>
                    </label>
                    <label class="flex items-center space-x-2 bg-white p-2.5 rounded-xl border border-pink-100 cursor-pointer">
                        <input type="checkbox" name="custom_options[]" value="Extra Sayur Segar" class="accent-pink-500 rounded">
                        <span>🥬 Extra Sayur</span>
                    </label>
                    <label class="flex items-center space-x-2 bg-white p-2.5 rounded-xl border border-pink-100 cursor-pointer">
                        <input type="checkbox" name="custom_options[]" value="Saus Mentai Spesial" class="accent-pink-500 rounded">
                        <span>🔥 Saus Mentai</span>
                    </label>
                    <label class="flex items-center space-x-2 bg-white p-2.5 rounded-xl border border-pink-100 cursor-pointer">
                        <input type="checkbox" name="custom_options[]" value="Roti Dipanggang (Toasted)" class="accent-pink-500 rounded">
                        <span>🍞 Roti Toasted</span>
                    </label>
                </div>
            </div>

            <!-- Bagian 3: Data Pembeli, Pengiriman & Multi-Payment -->
            <div class="border-t border-pink-100 pt-5 space-y-4">
                <h2 class="font-brand font-bold text-gray-800 text-lg">3. Data Pemesan &amp; Pembayaran</h2>
                
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="customer_name" required placeholder="Masukkan nama Anda"
                        class="w-full border border-pink-200 rounded-xl p-2.5 text-sm focus:outline-none focus:border-pink-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="tel" name="customer_phone" required placeholder="Contoh: 08123456789"
                        class="w-full border border-pink-200 rounded-xl p-2.5 text-sm focus:outline-none focus:border-pink-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Metode Pengambilan / Pengiriman *</label>
                    <select name="delivery_type" id="deliveryType" onchange="toggleAddress()" class="w-full border border-pink-200 rounded-xl p-2.5 text-sm bg-white focus:outline-none focus:border-pink-500">
                        <option value="Takeaway (Ambil di Gerai)">🛍️ Takeaway (Ambil Langsung di Gerai)</option>
                        <option value="Delivery (Kurir Instan)">🛵 Delivery (Antar Kurir ke Alamat)</option>
                    </select>
                </div>

                <div id="addressBox" class="hidden">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Pengantaran Lengkap *</label>
                    <textarea name="delivery_address" rows="2" placeholder="Masukkan nama jalan, nomor rumah, atau patokan..."
                        class="w-full border border-pink-200 rounded-xl p-2.5 text-sm focus:outline-none focus:border-pink-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Potong jadi 2 bagian, tanpa saus pedas..."
                        class="w-full border border-pink-200 rounded-xl p-2.5 text-sm focus:outline-none focus:border-pink-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Metode Pembayaran (Multi-Payment) *</label>
                    <select name="payment_method" required class="w-full border border-pink-200 rounded-xl p-2.5 text-sm bg-white focus:outline-none focus:border-pink-500">
                        <option value="QRIS / E-Wallet (GoPay, OVO, Dana)">📱 QRIS / E-Wallet (GoPay, OVO, Dana)</option>
                        <option value="Transfer Bank (BCA / Mandiri / BRI)">🏦 Transfer Bank (BCA / Mandiri / BRI)</option>
                        <option value="Bayar di Kasir (Cash)">💵 Bayar Tunai di Kasir (Khusus Takeaway)</option>
                    </select>
                </div>
            </div>

            <!-- Sticky Bottom Checkout Bar -->
            <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-pink-100 p-4 shadow-lg z-20">
                <div class="max-w-lg mx-auto flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] text-gray-500">Total Pembayaran</p>
                        <p class="font-brand text-xl font-bold text-pink-600" id="totalDisplay">Rp 0</p>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-[#F472B6] to-[#EC4899] hover:opacity-95 text-white font-bold px-6 py-3 rounded-2xl shadow-md transition text-sm">
                        Pesan Sando Sekarang &rarr;
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function changeQty(id, delta) {
            const input = document.getElementById('qty_' + id);
            let val = parseInt(input.value) || 0;
            val = Math.max(0, val + delta);
            input.value = val;
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.qty-input').forEach(input => {
                const qty = parseInt(input.value) || 0;
                const price = parseInt(input.dataset.price) || 0;
                total += qty * price;
            });
            document.getElementById('totalDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        function toggleAddress() {
            const type = document.getElementById('deliveryType').value;
            const box = document.getElementById('addressBox');
            if (type.includes('Delivery')) {
                box.classList.remove('hidden');
            } else {
                box.classList.add('hidden');
            }
        }

        function filterMenu() {
            const keyword = document.getElementById('searchMenu').value.toLowerCase();
            document.querySelectorAll('.menu-item').forEach(item => {
                const name = item.dataset.name;
                item.style.display = name.includes(keyword) ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>