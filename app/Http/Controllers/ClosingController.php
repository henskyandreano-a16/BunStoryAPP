<?php

namespace App\Http\Controllers;

use App\Models\Closing;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClosingController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.closing', $this->report($this->date($request->query('date'))) + [
            'history' => Closing::orderByDesc('date')->limit(30)->get(),
            'allPaid' => $this->income()->sum('total'),
            'allUnpaid' => Order::where('status', '!=', 'dibatalkan')->where('payment_status', '!=', 'lunas')->sum('total'),
        ]);
    }

    public function print(Request $request)
    {
        return view('admin.closing-print', $this->report($this->date($request->query('date'))));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date_format:Y-m-d|before_or_equal:' . now('Asia/Jakarta')->toDateString(),
            'opening_cash' => 'required|integer|min:0|max:1000000000',
            'expense' => 'required|integer|min:0|max:1000000000',
            'counted_cash' => 'required|integer|min:0|max:1000000000',
            'note' => 'nullable|string|max:500',
        ]);

        $report = $this->report($data['date']);
        $data['total_sales'] = $report['total'];
        $data['difference'] = $data['counted_cash'] - ($data['opening_cash'] + $report['methods']['cash'] - $data['expense']);

        Closing::updateOrCreate(['date' => $data['date']], $data);

        return redirect()->route('admin.closing', ['date' => $data['date']])->with('success', 'Closing tersimpan.');
    }

    private function date(?string $date): string
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $date) ? $date : now('Asia/Jakarta')->toDateString();
    }

    // Pemasukan: sudah lunas, dan tidak dibatalkan (kecuali uangnya hangus)
    private function income()
    {
        return Order::where('payment_status', 'lunas')
            ->where(fn ($w) => $w->where('status', '!=', 'dibatalkan')->orWhere('no_refund', true));
    }

    private function report(string $date): array
    {
        $day = Carbon::createFromFormat('Y-m-d', $date, 'Asia/Jakarta')->startOfDay();
        $range = fn ($query, $column) => $query
            ->where($column, '>=', $day->copy()->setTimezone(config('app.timezone')))
            ->where($column, '<', $day->copy()->addDay()->setTimezone(config('app.timezone')));

        // Uang dihitung pada hari pembayaran diterima, pesanan pada hari dibuat
        $paid = $range($this->income()->with('items'), 'paid_at')->get();
        $orders = $range(Order::with('items'), 'created_at')->orderBy('id')->get();

        $methods = [];
        foreach (array_keys(Order::PAYMENT) as $key) {
            $methods[$key] = $paid->where('payment_method', $key)->sum('total');
        }

        $sold = $orders->where('status', '!=', 'dibatalkan')->flatMap->items
            ->groupBy('product_name')
            ->map(fn ($items) => ['qty' => $items->sum('qty'), 'total' => $items->sum(fn ($i) => $i->price * $i->qty)])
            ->sortByDesc('qty');

        return [
            'date' => $date,
            'label' => $day->locale('id')->translatedFormat('l, d F Y'),
            'orders' => $orders,
            'methods' => $methods,
            'total' => $paid->sum('total'),
            'sold' => $sold,
            'done' => $orders->where('status', 'selesai')->count(),
            'cancelled' => $orders->where('status', 'dibatalkan')->count(),
            'running' => $orders->whereIn('status', ['baru', 'diproses', 'siap'])->count(),
            'unpaid' => $orders->where('status', '!=', 'dibatalkan')->where('payment_status', '!=', 'lunas')->sum('total'),
            'refunds' => $orders->where('status', 'dibatalkan')->where('no_refund', false)->whereIn('payment_status', ['lunas', 'verifikasi']),
            'closing' => Closing::where('date', $date)->first(),
        ];
    }
}
