<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'bs_orders';

    public const DELIVERY = ['takeaway' => 'Takeaway (Ambil di Gerai)', 'delivery' => 'Delivery (Diantar)'];
    public const PAYMENT = ['qris' => 'QRIS / E-Wallet', 'transfer' => 'Transfer Bank', 'cash' => 'Cash (Bayar di Kasir)'];
    public const PAYMENT_STATUS = ['menunggu' => 'Menunggu Pembayaran', 'verifikasi' => 'Menunggu Verifikasi', 'lunas' => 'Lunas', 'ditolak' => 'Bukti Ditolak'];
    public const STATUS = ['baru' => 'Pesanan Baru', 'diproses' => 'Diproses', 'siap' => 'Siap / Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];

    protected $fillable = [
        'code', 'customer_name', 'phone', 'delivery_method', 'address', 'note', 'custom',
        'payment_method', 'payment_status', 'payment_proof', 'reject_reason', 'cancel_reason', 'no_refund', 'paid_at', 'status', 'total',
    ];

    protected $casts = ['custom' => 'array', 'no_refund' => 'boolean', 'paid_at' => 'datetime'];

    // Catat kapan uang diterima, dipakai untuk closing harian
    protected static function booted(): void
    {
        static::saving(function (Order $order) {
            if ($order->isDirty('payment_status')) {
                $order->paid_at = $order->payment_status === 'lunas' ? now() : null;
            }
        });
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public const FLOW = ['baru', 'diproses', 'siap', 'selesai'];

    // Posisi di pelacak status; -1 = dibatalkan
    public function step(): int
    {
        $i = array_search($this->status ?? 'baru', self::FLOW, true);

        return $i === false ? -1 : $i;
    }

    public function canCancel(): bool
    {
        return in_array($this->status ?? 'baru', ['baru', 'diproses', 'siap']);
    }

    public function chatClosed(): bool
    {
        return $this->status === 'selesai';
    }

    // Uang hangus jika pesanan custom DAN sudah siap
    public function noRefundIfCancelled(): bool
    {
        return ! empty($this->custom) && $this->status === 'siap';
    }

    public function waLink(): string
    {
        $number = preg_replace('/^0/', '62', preg_replace('/\D/', '', $this->phone));

        return "https://wa.me/{$number}?text=" . rawurlencode("Halo {$this->customer_name}, ini Bun Story soal pesanan {$this->code}.");
    }

    // URL memakai kode acak supaya pesanan orang lain tidak bisa ditebak
    public function getRouteKeyName()
    {
        return 'code';
    }
}
