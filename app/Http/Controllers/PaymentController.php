<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function process(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $fullName = trim($request->first_name . ' ' . $request->last_name);
        $whatsapp = $request->phone;
        $address = $request->address . ', ' . $request->city;

        $subtotal = 0;
        foreach ($cart as $id => $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $subtotal * 1.05,
            'status' => 'pending',
            'payment_status' => $request->payment_method === 'credit_card' ? 'paid' : 'pending_confirmation',
            'payment_method' => $request->payment_method,
            'delivery_status' => 'pending',
            'delivery_code' => null,
            'whatsapp_number' => $whatsapp,
            'shipping_address' => $address,
        ]);

        // Save items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // store order id in session for success page
        session()->put('order_id', $order->id);

        // clear cart
        session()->forget('cart');

        return redirect()->route('success');
    }

    /**
     * Placeholder helper that would send WhatsApp delivery code.
     * No real credentials or external calls here — just logs for now.
     */
    public function sendWhatsAppDeliveryCode(string $phone, string $code): bool
    {
        try {
            $clean = preg_replace('/[^0-9+]/', '', $phone);
            Log::info("[Placeholder WhatsApp] Send code {$code} to {$clean}");
            // Placeholder success
            return true;
        } catch (\Exception $e) {
            Log::error('WhatsApp placeholder failed: ' . $e->getMessage());
            return false;
        }
    }
}
