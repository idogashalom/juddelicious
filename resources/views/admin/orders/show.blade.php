@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card-premium p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Order Items</h5>
                    <span class="badge bg-gold text-dark px-3 py-2">ORD-{{ $order->id }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th class="border-0">Product</th>
                                <th class="border-0">Price</th>
                                <th class="border-0">Qty</th>
                                <th class="border-0 text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                onerror="this.src='{{ $item->product->image ?: 'https://via.placeholder.com/50?text=' . urlencode($item->product->name) }}'"
                                                class="rounded me-3" width="50">
                                            <span class="fw-semibold">{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td>₦{{ number_format($item->price) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">₦{{ number_format($item->price * $item->quantity) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        @php $subtotal = $order->items->sum(fn($i) => $i->price * $i->quantity); @endphp
                        <span class="fw-semibold">₦{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Tax (5%)</span>
                        <span class="fw-semibold">₦{{ number_format($subtotal * 0.05) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                        <h5 class="fw-bold">Total</h5>
                        <h4 class="fw-bold text-gold">₦{{ number_format($order->total_amount) }}</h4>
                    </div>
                </div>
            </div>

            @if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending_confirmation')
                <div class="card-premium p-4 mb-4 border-gold">
                    <h5 class="fw-bold mb-3"><i class="fas fa-university text-gold me-2"></i> Confirm Bank Transfer</h5>
                    <p class="text-secondary small">The customer selected Bank Transfer. Please verify payment in your
                        account before confirming.</p>
                    <form action="{{ route('admin.orders.confirm-payment', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-gold px-4">Confirm Payment Received</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card-premium p-4 mb-4">
                <h5 class="fw-bold mb-4">Customer Info</h5>
                <div class="d-flex align-items-center mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name) }}&background=FFD700&color=000"
                        class="rounded-circle me-3" width="50">
                    <div>
                        <h6 class="mb-0 fw-bold">{{ $order->user->name }}</h6>
                        <small class="text-secondary">{{ $order->user->email }}</small>
                    </div>
                </div>
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Shipping Address</h6>
                    <p class="mb-0 small">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Payment Info</h6>
                    <p class="mb-0 small text-capitalize">
                        <i
                            class="fas {{ $order->payment_method === 'bank_transfer' ? 'fa-university' : 'fa-credit-card' }} me-2"></i>
                        {{ str_replace('_', ' ', $order->payment_method) }}
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning' }} ms-2">
                            {{ str_replace('_', ' ', $order->payment_status) }}
                        </span>
                    </p>
                </div>
            </div>

            @if ($order->status === 'pending')
                <div class="card-premium p-4 mb-4 border-gold">
                    <h5 class="fw-bold mb-3">Confirm Order</h5>
                    <form action="{{ route('admin.orders.confirm-payment', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-gold w-100 p-3">Confirm Order</button>
                    </form>
                </div>
            @endif

            <div class="card-premium p-4 mb-4">
                <h5 class="fw-bold mb-4">Delivery Tracking</h5>
                <form action="{{ route('admin.orders.update-tracking', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Status</label>
                        <select name="delivery_status" class="form-select p-3 border-0 bg-light">
                            <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="preparing" {{ $order->delivery_status == 'preparing' ? 'selected' : '' }}>
                                Preparing</option>
                            <option value="on_the_way" {{ $order->delivery_status == 'on_the_way' ? 'selected' : '' }}>On
                                the Way</option>
                            <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>
                                Delivered</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Lat</label>
                            <input type="text" name="latitude" class="form-control p-2 border-0 bg-light"
                                value="{{ $order->latitude }}" placeholder="Lat">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Lng</label>
                            <input type="text" name="longitude" class="form-control p-2 border-0 bg-light"
                                value="{{ $order->longitude }}" placeholder="Lng">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 p-3">Update Tracking</button>
                </form>
                @if ($order->delivery_code)
                    <div class="mt-3 text-center">
                        <small class="text-secondary">Delivery Code: <span
                                class="fw-bold text-gold">{{ $order->delivery_code }}</span></small>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
