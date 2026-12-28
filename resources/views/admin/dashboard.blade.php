<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Bun Story</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFF5F8; }
        .font-brand { font-family: 'Fredoka', sans-serif; }
    </style>
</head>
<body class="p-4 md:p-8">
    @php
        $lunas = $uangMasukLunas ?? ($totalRevenue ?? 0);
        $menunggu = $menungguPembayaran ?? ($pendingRevenue ?? 0);
        $totalTrx = $totalTransaksi ?? ($totalOrders ?? $orders->count());
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Header Admin Bun Story -->
        <div class="bg-white p-5 rounded-3xl shadow-sm border border-pink-100 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-pink-50 rounded-full p-1 border border-pink-200 overflow-hidden flex items-center justify-center">
                    <img src="{{ asset('images/logo-bunny-sando.png') }}" alt="Logo Bun Story" class="w-full h-full object-cover">
                </div>
                <div>
                    <h1 class="font-brand text-xl font-bold text-gray-800">Bun Story — Admin Panel</h1>
                    <p class="text-xs text-gray-500">Manajemen Menu Sando, Rekap Penjualan &amp; Tracking Pesanan</p>
                </div>
            </div>
            <a href="{{ route('order.index') }}" target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2.5 rounded-2xl text-xs font-bold shadow-sm transition">
                Lihat Halaman Pembeli &rarr;
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kartu Rekap Keuangan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-100">
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Uang Masuk Lunas</span>
                <p class="font-brand text-2xl font-bold text-gray-800 mt-3">Rp {{ number_format((int) $lunas, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">Dari QRIS, E-Wallet, Transfer &amp; Selesai</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-100">
                <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Menunggu Pembayaran</span>
                <p class="font-brand text-2xl font-bold text-gray-800 mt-3">Rp {{ number_format((int) $menunggu, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">Pesanan bayar tunai di kasir</p>
            </div>
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-100">
                <span class="text-xs font-semibold text-pink-600 bg-pink-50 px-2.5 py-1 rounded-full">Total Pesanan</span>
                <p class="font-brand text-2xl font-bold text-gray-800 mt-3">{{ (int) $totalTrx }} Transaksi</p>
                <p class="text-xs text-gray-400 mt-1">Takeaway &amp; Delivery Bun Story</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Upload Produk Sando -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-100 h-fit">
                <h2 class="font-brand text-lg font-bold text-gray-800 mb-4">Upload Menu Sando Baru</h2>
                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Menu</label>
                        <select name="category" class="w-full border border-pink-200 rounded-xl p-2.5 text-sm bg-white">
                            <option value="Savory Sando">🥪 Savory Sando (Katsu / Egg / Beef)</option>
                            <option value="Fruit Sando">🍓 Japanese Fruit Sando</option>
                            <option value="Bundling">🎁 Paket Bundling Promo</option>
                            <option value="Minuman">🍵 Minuman &amp; Side Dish</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="name" required placeholder="Contoh: Chicken Katsu Sando" class="w-full border border-pink-200 rounded-xl p-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" required placeholder="Contoh: 25000" class="w-full border border-pink-200 rounded-xl p-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Produk</label>
                        <input type="file" name="image" accept="image/*" class="w-full border border-pink-200 rounded-xl p-2 text-xs">
                    </div>
                    <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3 rounded-2xl shadow-sm transition text-sm">
                        + Tambah ke Katalog
                    </button>
                </form>

                <!-- Daftar Menu Aktif -->
                <h3 class="font-brand font-bold text-gray-800 mt-8 mb-3 border-t border-pink-100 pt-4">Katalog Menu Aktif</h3>
                <div class="space-y-3">
                    @forelse($products as $product)
                    <div class="flex justify-between items-center bg-pink-50/50 p-3 rounded-2xl border border-pink-100">
                        <div>
                            <p class="font-bold text-xs text-gray-800">{{ $product->name }}</p>
                            <p class="text-xs text-pink-600 font-semibold">Rp {{ number_format((int) $product->price, 0, ',', '.') }}</p>
                        </div>
                        <form action="{{ route('admin.product.delete', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-500 text-xs font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400">Belum ada produk yang ditambahkan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Tabel Rekap Pesanan & Real-Time Tracking -->
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-pink-100 overflow-x-auto">
                <h2 class="font-brand text-lg font-bold text-gray-800 mb-4">Rekap Penjualan &amp; Status Tracking</h2>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-pink-100 bg-pink-50/70 text-pink-900 text-xs">
                            <th class="p-3 rounded-tl-xl">ID &amp; Pemesan</th>
                            <th class="p-3">Detail Sando &amp; Custom</th>
                            <th class="p-3">Total &amp; Bayar</th>
                            <th class="p-3 rounded-tr-xl">Tracking Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @forelse($orders as $order)
                        <tr class="hover:bg-pink-50/30">
                            <td class="p-3 align-top">
                                <span class="inline-block text-[11px] font-bold text-pink-700 bg-pink-100 px-2 py-0.5 rounded-md mb-1">#{{ $order->id }}</span>
                                <p class="font-bold text-gray-800">{{ $order->customer_name }}</p>
                                <p class="text-xs text-gray-500">{{ $order->customer_phone }}</p>
                                @if($order->notes)
                                    <p class="text-[11px] text-pink-600 bg-pink-50 p-1.5 rounded-lg mt-1.5">{{ $order->notes }}</p>
                                @endif
                            </td>
                            <td class="p-3 align-top">
                                <ul class="space-y-1 text-xs text-gray-700">
                                    @foreach($order->items as $item)
                                        <li>• <span class="font-semibold">{{ $item->product?->name ?? 'Menu dihapus' }}</span> ({{ $item->quantity }}x)</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="p-3 align-top">
                                <p class="font-bold text-gray-800">Rp {{ number_format((int) $order->total_amount, 0, ',', '.') }}</p>
                                <span class="inline-block text-[11px] text-gray-500 mt-0.5">{{ $order->payment_method }}</span>
                            </td>
                            <td class="p-3 align-top">
                                <form action="{{ route('admin.order.status', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="border border-pink-200 rounded-xl p-1.5 text-xs font-semibold
                                        {{ $order->status == 'completed' ? 'bg-emerald-100 text-emerald-800' : ($order->status == 'paid' ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800') }}">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Belum Bayar</option>
                                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>👩‍🍳 Lunas / Diproses</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Selesai / Diantar</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-xs text-gray-400">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
