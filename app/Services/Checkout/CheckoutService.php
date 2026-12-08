<?php

namespace App\Services\Checkout;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function placeOrder(Cart $cart, array $payload): Order
    {
        return DB::transaction(function () use ($cart, $payload) {
            $subtotal = $cart->items->sum(fn ($item) => $item->unit_price * $item->quantity);
            $tax = round($subtotal * 0.08, 2);
            $shipping = 12;
            $grandTotal = $subtotal + $tax + $shipping;

            $order = Order::create([
                'user_id' => auth()->id(),
                'number' => 'ORD-' . Str::upper(Str::random(10)),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'tax_total' => $tax,
                'shipping_total' => $shipping,
                'grand_total' => $grandTotal,
                'billing_address' => $payload['billing_address'],
                'shipping_address' => $payload['shipping_address'],
                'notes' => $payload['notes'] ?? null,
                'payment_method' => $payload['payment_method'] ?? 'stripe',
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->unit_price * $item->quantity,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });
    }
}
