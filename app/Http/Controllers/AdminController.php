<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Message;
use App\Models\Option;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (! hash_equals((string) config('toko.admin_password'), (string) $request->input('password'))) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.index');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();

        return redirect()->route('home');
    }

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['menu', 'ulasan', 'pengaturan']) ? $request->query('tab') : 'pesanan';
        $filter = in_array($request->query('filter'), ['semua', 'selesai', 'dibatalkan']) ? $request->query('filter') : 'aktif';
        $q = trim((string) $request->query('q'));

        $orders = Order::with('items.product')
            ->withCount(['messages as unread' => fn ($m) => $m->where('sender', 'pembeli')->whereNull('read_at')])
            ->when($filter === 'aktif', fn ($query) => $query->where(fn ($w) => $w
                ->whereIn('status', ['baru', 'diproses', 'siap'])
                ->orWhere(fn ($s) => $s->where('status', 'selesai')->where('payment_status', '!=', 'lunas'))
                ->orWhere(fn ($s) => $s->where('status', 'dibatalkan')
                    ->whereHas('messages', fn ($m) => $m->where('sender', 'pembeli')->whereNull('read_at')))))
            ->when(in_array($filter, ['selesai', 'dibatalkan']), fn ($query) => $query->where('status', $filter))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('code', 'like', "%{$q}%")
                ->orWhere('customer_name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.index', [
            'tab' => $tab,
            'filter' => $filter,
            'q' => $q,
            'orders' => $orders,
            'products' => Product::orderBy('category')->orderBy('name')->get(),
            'options' => Option::orderBy('id')->get(),
            'toko' => Setting::toko(),
            'reviews' => Review::with('customer')->latest()->paginate(20, ['*'], 'halaman')->withQueryString(),
            'customers' => Customer::orderBy('name')->get(),
            'state' => $this->state(),
        ]);
    }

    // Dipakai halaman admin untuk memberi tahu ada pesanan / chat / bukti baru
    public function notifications()
    {
        return response()->json($this->state());
    }

    private function state(): array
    {
        return [
            'order' => (int) Order::max('id'),
            'chat' => (int) Message::where('sender', 'pembeli')->max('id'),
            'review' => (int) Review::max('id'),
            'proof' => Order::where('payment_status', 'verifikasi')->count(),
        ];
    }

    public function updateOrder(Request $request, Order $order)
    {
        $order->update($request->validate([
            'status' => ['sometimes', 'required', Rule::in(array_keys(Order::STATUS))],
            'payment_status' => ['sometimes', 'required', Rule::in(array_keys(Order::PAYMENT_STATUS))],
        ]));

        return back()->with('success', "Pesanan {$order->code} diperbarui.");
    }

    public function rejectProof(Request $request, Order $order)
    {
        abort_unless($order->payment_status === 'verifikasi' && $order->status !== 'dibatalkan', 403);

        $reason = $request->validate(['reason' => 'required|string|max:200'], ['reason.required' => 'Alasan penolakan wajib diisi.'])['reason'];

        $order->update(['payment_status' => 'ditolak', 'reject_reason' => $reason]);
        $order->messages()->create(['sender' => 'admin', 'body' => "Bukti pembayaran ditolak. Alasan: {$reason}"]);

        return back()->with('success', "Bukti pesanan {$order->code} ditolak.");
    }

    public function resetCustomer(Customer $customer)
    {
        $temporary = Str::random(8);
        $customer->update(['password' => $temporary]);

        return back()->with('success', "Password sementara untuk {$customer->name}: {$temporary} (kirim ke pelanggan, hanya tampil sekali).");
    }

    public function replyReview(Request $request, Review $review)
    {
        $review->update($request->validate(['reply' => 'nullable|string|max:1000']));

        return back()->with('success', 'Balasan disimpan.');
    }

    public function toggleReview(Review $review)
    {
        $review->update(['is_hidden' => ! $review->is_hidden]);

        return back()->with('success', $review->is_hidden ? 'Ulasan disembunyikan.' : 'Ulasan ditampilkan.');
    }

    public function receipt(Order $order)
    {
        return view('admin.receipt', ['order' => $order->load('items')]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Tanggal', 'Nama', 'No HP', 'Item', 'Total', 'Pembayaran', 'Status Bayar', 'Status']);

            // Cegah teks pembeli dibaca sebagai rumus oleh Excel
            $safe = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

            foreach (Order::with('items')->latest()->get() as $o) {
                fputcsv($out, array_map($safe, [
                    $o->code,
                    $o->created_at->timezone('Asia/Jakarta')->format('d-m-Y H:i'),
                    $o->customer_name,
                    $o->phone,
                    $o->items->map(fn ($i) => "{$i->qty}x {$i->product_name}")->implode(', '),
                    $o->total,
                    Order::PAYMENT[$o->payment_method],
                    Order::PAYMENT_STATUS[$o->payment_status],
                    Order::STATUS[$o->status],
                ]));
            }
            fclose($out);
        }, 'penjualan-bunstory.csv');
    }

    public function proof(Order $order)
    {
        abort_unless($order->payment_proof, 404);

        return Storage::disk('local')->response($order->payment_proof);
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate([
            'bank' => 'required|string|max:50',
            'rekening' => ['required', 'regex:/^[0-9 .\-]{5,30}$/'],
            'atas_nama' => 'required|string|max:100',
            'is_open' => 'required|in:0,1',
            'info' => 'nullable|string|max:200',
            'wa' => ['required', 'regex:/^[0-9+]{9,15}$/'],
        ], ['rekening.regex' => 'Nomor rekening hanya boleh angka.']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function uploadImage(Request $request, string $type)
    {
        $request->validate(['file' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);

        // Hapus gambar lama lalu simpan yang baru
        foreach (glob(public_path("uploads/{$type}.*")) as $old) {
            unlink($old);
        }

        $file = $request->file('file');
        $file->move(public_path('uploads'), $type . '.' . $file->extension());

        return back()->with('success', strtoupper($type) . ' berhasil diperbarui.');
    }

    public function storeProduct(Request $request)
    {
        Product::create($this->productData($request));

        return back()->with('success', 'Menu ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $product->update($this->productData($request));

        return back()->with('success', 'Menu diperbarui.');
    }

    public function toggleProduct(Product $product)
    {
        $product->update(['is_available' => ! $product->is_available]);

        return back()->with('success', $product->name . ($product->is_available ? ' tersedia lagi.' : ' ditandai habis.'));
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Menu dihapus.');
    }

    public function storeOption(Request $request)
    {
        Option::create($this->optionData($request));

        return back()->with('success', 'Pilihan custom ditambahkan.');
    }

    public function updateOption(Request $request, Option $option)
    {
        $option->update($this->optionData($request, $option));

        return back()->with('success', 'Pilihan custom diperbarui.');
    }

    public function toggleOption(Option $option)
    {
        $option->update(['is_available' => ! $option->is_available]);

        return back()->with('success', 'Ketersediaan diperbarui.');
    }

    public function destroyOption(Option $option)
    {
        $option->delete();

        return back()->with('success', 'Pilihan custom dihapus.');
    }

    private function optionData(Request $request, ?Option $option = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('bs_options', 'name')->ignore($option?->id)],
            'price' => 'required|integer|min:0|max:1000000',
        ], ['name.unique' => 'Nama pilihan sudah ada.']);
    }

    private function productData(Request $request): array
    {
        $data = $request->validate([
            'category' => 'required|string|max:50',
            'name' => 'required|string|max:100',
            'price' => 'required|integer|min:0|max:10000000',
            'description' => 'nullable|string|max:200',
            'image' => 'nullable|image|max:4096',
        ]);

        unset($data['image']);

        if ($file = $request->file('image')) {
            $filename = Str::random(20) . '.' . $file->extension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = 'uploads/' . $filename;
        }

        return $data;
    }
}
