<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Closing {{ $date }}</title>
    <style>
        body { font-family: monospace; max-width: 320px; margin: 10px auto; }
        table { width: 100%; }
        td:last-child { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    @php $rp = fn ($n) => number_format($n, 0, ',', '.'); @endphp
    <h2 style="text-align:center">Bun Story<br>Closing Harian</h2>
    <p style="text-align:center">{{ $label }}</p>
    <hr>
    <table>
        @foreach ($sold as $name => $row)
            <tr><td>{{ $row['qty'] }}x {{ $name }}</td><td>{{ $rp($row['total']) }}</td></tr>
        @endforeach
    </table>
    <hr>
    <table>
        @foreach (\App\Models\Order::PAYMENT as $key => $name)
            <tr><td>{{ $name }}</td><td>{{ $rp($methods[$key]) }}</td></tr>
        @endforeach
        <tr><td><b>TOTAL PENJUALAN</b></td><td><b>{{ $rp($total) }}</b></td></tr>
        <tr><td>Pesanan masuk</td><td>{{ $orders->count() }}</td></tr>
        <tr><td>Selesai</td><td>{{ $done }}</td></tr>
        <tr><td>Dibatalkan</td><td>{{ $cancelled }}</td></tr>
        <tr><td>Belum dibayar</td><td>{{ $rp($unpaid) }}</td></tr>
        @if ($closing)
            <tr><td>Modal awal</td><td>{{ $rp($closing->opening_cash) }}</td></tr>
            <tr><td>Pengeluaran</td><td>{{ $rp($closing->expense) }}</td></tr>
            <tr><td>Uang dihitung</td><td>{{ $rp($closing->counted_cash) }}</td></tr>
            <tr><td>Selisih</td><td>{{ $rp($closing->difference) }}</td></tr>
        @endif
    </table>
    @if ($closing?->note)
        <p>Catatan: {{ $closing->note }}</p>
    @endif
    <p style="margin-top:50px">Kasir: ______________</p>
</body>
</html>
