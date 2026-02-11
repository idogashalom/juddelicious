@extends('layouts.app')

@section('content')
    <section class="container py-5 my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card-premium p-5 shadow-lg border-gold border-2">
                    <div class="mb-5">
                        <div class="bg-gold d-inline-flex p-4 rounded-circle shadow-lg mb-4">
                            <i class="fas fa-check fs-1 text-dark"></i>
                        </div>
                        <h1 class="fw-bold display-5" style="font-family: 'Playfair Display', serif;">Order <span
                                class="text-gold">Confirmed!</span></h1>
                        <p class="text-secondary fs-5 mt-3">Your premium culinary journey has officially begun.</p>
                    </div>

                    <div class="bg-light p-4 rounded-4 mb-5 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Order Status:</span>
                            <span class="fw-bold">{{ $order ? ucfirst($order->status) : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Estimated Delivery:</span>
                            <span class="fw-bold">30 - 45 Mins</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Email Confirmation:</span>
                            <span class="fw-bold">{{ auth()->user()->email }}</span>
                        </div>

                        <hr>

                        @if ($order && $order->status === 'confirmed' && $order->delivery_code)
                            <div class="alert alert-success border-0">
                                <strong>Delivery Code:</strong> <span
                                    class="fw-bold text-gold">{{ $order->delivery_code }}</span>
                            </div>
                        @elseif($order && $order->status === 'pending')
                            <div class="alert alert-info border-0">
                                Waiting for admin confirmation. Your delivery code will be sent via WhatsApp.
                            </div>
                        @endif
                    </div>

                    <p class="text-secondary mb-5">We've sent a detailed receipt and tracking link to your email. Thank you
                        for choosing Juddelicious.</p>

                    <div class="d-flex gap-3 justify-content-center">
                        <a href="{{ route('home') }}" class="btn btn-gold px-4 py-3 fw-bold">Return Home</a>
                        @if ($order && $order->delivery_code)
                            <a href="{{ route('order.track', ['code' => $order->delivery_code]) }}"
                                class="btn btn-outline-dark px-4 py-3 fw-bold">Track Order</a>
                        @endif
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-secondary">Need assistance with your order? <a href="{{ route('contact') }}"
                            class="text-gold fw-bold text-decoration-none">Contact Support</a></p>
                </div>
            </div>
        </div>
    </section>
@endsection
