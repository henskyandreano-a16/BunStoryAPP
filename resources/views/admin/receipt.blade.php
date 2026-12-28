<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $order->code }}</title>
    <style>
        body { font-family: monospace; max-width: 280px; margin: 10px auto; }
        td:last-child { text-align: right; }
        table { width: 100%; }
    </style>
</head>
<body onload="window.print()">
    <h2 style="text-align:center">Bun Story</h2>
    <p>{{ $order->code }}<br>{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}<br>{{ $order->customer_name }}</p>
    <hr>
    <table>
        @foreach ($order->items as $i)
            <tr><td>{{ $i->qty }}x {{ $i->product_name }}</td><td>{{ number_format($i->price * $i->qty, 0, ',', '.') }}</td></tr>
        @endforeach
        <tr><td><b>TOTAL</b></td><td><b>{{ number_format($order->total, 0, ',', '.') }}</b></td></tr>
    </table>
    @if ($order->custom)
        <p>Custom: {{ implode(', ', $order->custom) }}</p>
    @endif
    <hr>
    <p>{{ \App\Models\Order::PAYMENT[$order->payment_method] }} - {{ \App\Models\Order::PAYMENT_STATUS[$order->payment_status] }}</p>
    <p style="text-align:center">Terima kasih!</p>
</body>
</html>
