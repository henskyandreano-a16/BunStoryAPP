<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function buyerIndex(Order $order)
    {
        return $this->data($order, 'pembeli');
    }

    public function buyerStore(Request $request, Order $order)
    {
        return $this->send($request, $order, 'pembeli');
    }

    public function adminShow(Order $order)
    {
        return view('admin.chat', ['order' => $order->load('items.product')]);
    }

    public function adminIndex(Order $order)
    {
        return $this->data($order, 'admin');
    }

    public function adminStore(Request $request, Order $order)
    {
        return $this->send($request, $order, 'admin');
    }

    private function send(Request $request, Order $order, string $sender)
    {
        abort_if($order->chatClosed(), 403, 'Chat sudah ditutup.');

        $data = $request->validate(['body' => 'required|string|max:1000']);
        $order->messages()->create(['sender' => $sender, 'body' => $data['body']]);

        return $this->data($order, $sender);
    }

    private function data(Order $order, string $viewer)
    {
        // Tandai pesan dari lawan bicara sebagai sudah dibaca
        $order->messages()->where('sender', '!=', $viewer)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json([
            'status' => Order::STATUS[$order->status],
            'payment_status' => Order::PAYMENT_STATUS[$order->payment_status],
            'payment_key' => $order->payment_status,
            'reject_reason' => $order->reject_reason,
            'can_cancel' => $order->canCancel(),
            'no_refund' => $order->noRefundIfCancelled(),
            'chat_closed' => $order->chatClosed(),
            'step' => $order->step(),
            'messages' => $order->messages()->orderBy('id')->get()->map(fn ($m) => [
                'sender' => $m->sender,
                'body' => $m->body,
                'time' => $m->created_at->timezone('Asia/Jakarta')->format('d/m H:i'),
            ]),
        ]);
    }
}
