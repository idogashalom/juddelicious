<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;

class TrackingController extends Controller
{
    public function track($code)
    {
        $order = Order::where('delivery_code', $code)->firstOrFail();
        return view('pages.track', compact('order'));
    }

    public function getLocation($code)
    {
        $order = Order::where('delivery_code', $code)->firstOrFail();
        return response()->json([
            'latitude' => $order->latitude,
            'longitude' => $order->longitude,
            'delivery_status' => $order->delivery_status
        ]);
    }
}
