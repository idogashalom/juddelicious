<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);
        // Only confirm if still pending / not yet confirmed
        if ($order->status === 'pending' || !$order->delivery_code) {
            $deliveryCode = Order::generateUniqueDeliveryCode();

            $order->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'delivery_code' => $deliveryCode,
                'delivery_status' => 'preparing'
            ]);

            // Attempt to send WhatsApp via service (placeholder-safe)
            try {
                $wa = new WhatsAppService();
                $sent = $wa->sendDeliveryCode($order->whatsapp_number, $deliveryCode);
                if (! $sent) {
                    Log::warning('WhatsApp sending returned false for order: ' . $order->id);
                }
            } catch (\Exception $e) {
                Log::error('WhatsApp send error: ' . $e->getMessage());
            }

            return back()->with('success', 'Order confirmed and delivery code generated: ' . $deliveryCode);
        }

        return back()->with('info', 'Order already confirmed.');
    }

    public function updateTracking(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'delivery_status' => 'required|in:pending,preparing,on_the_way,delivered',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $order->update($request->only(['delivery_status', 'latitude', 'longitude']));

        return back()->with('success', 'Delivery tracking updated successfully.');
    }
}
