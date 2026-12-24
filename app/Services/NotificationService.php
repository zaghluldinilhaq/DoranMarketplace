<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreNotification;

class NotificationService
{
    public function notifyOrderEvent(Order $order, string $title, string $message): void
    {
        $emailRecipient = $order->address['email'] ?? $order->user?->email ?? 'tamu@doranmarketplace.id';
        $phoneRecipient = $order->address['phone'] ?? $order->user?->phone ?? '-';

        StoreNotification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'channel' => 'email',
            'recipient' => $emailRecipient,
            'title' => $title,
            'message' => $message,
            'sent_at' => now(),
        ]);

        StoreNotification::create([
            'user_id' => $order->user_id,
            'order_id' => $order->id,
            'channel' => 'whatsapp',
            'recipient' => $phoneRecipient,
            'title' => $title,
            'message' => $message,
            'sent_at' => now(),
        ]);
    }
}
