<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OrderMailService
{
    public static function sendOrderReceived(Order $order): bool
    {
        try {
            $order->loadMissing('items');

            $toEmail = $order->customer_email;
            if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                $toEmail = 'recallinfotech@gmail.com';
            }

            Mail::send('emails.order_received', ['order' => $order], function ($message) use ($order, $toEmail) {
                $message->to($toEmail, $order->customer_name ?: 'Valued Customer')
                        ->bcc('recallinfotech@gmail.com', 'Ranveli Admin')
                        ->subject("Order Confirmed #{$order->order_number} - RANVELI CREATIONS");
            });

            Log::info("Order received email dispatched successfully for order #{$order->order_number} to {$toEmail}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send order received email for #{$order->order_number}: " . $e->getMessage());
            return false;
        }
    }

    public static function sendOrderStatusChanged(Order $order, ?string $note = null): bool
    {
        try {
            $order->loadMissing('items');

            $toEmail = $order->customer_email;
            if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                $toEmail = 'recallinfotech@gmail.com';
            }

            Mail::send('emails.order_status_changed', ['order' => $order, 'note' => $note], function ($message) use ($order, $toEmail) {
                $message->to($toEmail, $order->customer_name ?: 'Valued Customer')
                        ->subject("Shipment Status: {$order->order_status} - Order #{$order->order_number} | RANVELI");
            });

            Log::info("Order status update email dispatched for #{$order->order_number} ({$order->order_status}) to {$toEmail}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send order status email for #{$order->order_number}: " . $e->getMessage());
            return false;
        }
    }
}

