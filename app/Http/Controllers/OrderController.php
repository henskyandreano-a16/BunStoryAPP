<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        // Menu terlaris dari pesanan asli (yang dibatalkan tidak dihitung)
        $sold = OrderItem::whereIn('order_id', Order::where('status', '!=', 'dibatalkan')->select('id'))
            ->selectRaw('product_id, SUM(qty) as total')->groupBy('product_id')->pluck('total', 'product_id');

        return view('home', [
            'favorites' => Product::where('is_available', true)->findMany($sold->keys())
                ->sortByDesc(fn ($p) => $sold[$p->id])->take(5)->values(),
            'rating' => round((float) Review::visible()->avg('rating'), 1),
            'reviewCount' => Review::visible()->count(),
            'products' => Product::orderByDesc('is_available')->orderBy('category')->orderBy('name')->get(),
            'myOrders' => Order::whereIn('code', session('my_orders', []))->get(),
            'toko' => Setting::toko(),
            'options' => Option::where('is_available', true)->get(),
            'reviews' => Review::visible()->with('customer')->latest()->take(3)->get(),
        ]);
    }

    public function mine()
    {
        return view('my-orders', [
            'myOrders' => Order::whereIn('code', session('my_orders', []))->latest()->take(30)->get(),
        ]);
    }

    public function store(Request $request)
    {
        if (Setting::toko()['is_open'] !== '1') {
            throw ValidationException::withMessages(['qty' => 'Maaf, toko sedang tutup.']);
        }

        $prices = Option::where('is_available', true)->pluck('price', 'name');

        $data = $request->validate([
            'qty' => 'required|array',
            'qty.*' => 'integer|min:0|max:100',
            'custom' => 'nullable|array',
            'custom.*' => [Rule::in($prices->keys()->all())],
            'customer_name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+]{9,15}$/'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY))],
            'address' => 'required_if:delivery_method,delivery|nullable|string|max:500',
            'note' => 'nullable|string|max:500',
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT))],
        ], [
            'phone.regex' => 'No. HP hanya boleh angka, 9 sampai 15 digit.',
            'address.required_if' => 'Alamat wajib diisi untuk delivery.',
        ]);

        $qty = array_filter($data['qty']);
        $products = Product::where('is_available', true)->findMany(array_keys($qty));

        if (empty($qty) || $products->count() !== count($qty)) {
            throw ValidationException::withMessages(['qty' => 'Pilih minimal 1 menu yang masih tersedia.']);
        }

        // Total dihitung di server, bukan dari browser
        $custom = $data['custom'] ?? [];
        $total = $products->sum(fn ($p) => $p->price * $qty[$p->id])
            + collect($custom)->sum(fn ($c) => $prices[$c]);

        $order = DB::transaction(function () use ($data, $custom, $total, $products, $qty) {
            $order = Order::create([
                'code' => 'BS-' . Str::upper(Str::random(10)),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'delivery_method' => $data['delivery_method'],
                'address' => $data['address'] ?? null,
                'note' => $data['note'] ?? null,
                'custom' => $custom,
                'payment_method' => $data['payment_method'],
                'total' => $total,
            ]);

            foreach ($products as $p) {
                $order->items()->create([
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'price' => $p->price,
                    'qty' => $qty[$p->id],
                ]);
            }

            return $order;
        });

        // Diingat di browser pembeli supaya bisa dibuka lagi
        $request->session()->push('my_orders', $order->code);

        return redirect()->route('order.show', $order)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function track(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:20', 'phone' => 'required|string|max:20']);

        $order = Order::where('code', Str::upper(trim($data['code'])))->where('phone', trim($data['phone']))->first();

        if (! $order) {
            throw ValidationException::withMessages(['code' => 'Pesanan tidak ditemukan. Cek kode dan no. HP.']);
        }

        $request->session()->push('my_orders', $order->code);

        return redirect()->route('order.show', $order);
    }

    public function show(Order $order)
    {
        return view('payment', ['order' => $order->load('items'), 'toko' => Setting::toko()]);
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->canCancel(), 403);

        $noRefund = $order->noRefundIfCancelled();
        $reason = $request->validate([
            'cancel_reason' => 'required|string|max:200',
            'agree' => $noRefund ? 'accepted' : 'nullable',
        ], [
            'cancel_reason.required' => 'Alasan pembatalan wajib diisi.',
            'agree.accepted' => 'Centang persetujuan bahwa uang tidak dikembalikan.',
        ])['cancel_reason'];

        $order->update(['status' => 'dibatalkan', 'cancel_reason' => $reason, 'no_refund' => $noRefund]);

        // Admin ikut diberi tahu lewat chat
        $order->messages()->create(['sender' => 'pembeli', 'body' => "Saya membatalkan pesanan. Alasan: {$reason}"]);

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function proof(Request $request, Order $order)
    {
        abort_if($order->payment_method === 'cash' || $order->payment_status === 'lunas' || $order->status === 'dibatalkan', 403);

        $request->validate(['proof' => 'required|image|max:4096']);

        $order->update([
            'payment_proof' => $request->file('proof')->store('proofs', 'local'),
            'payment_status' => 'verifikasi',
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }
}
