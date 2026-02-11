@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="card-premium p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h5 class="fw-bold mb-0">Order History</h5>
            <p class="text-secondary mb-0">Monitor and manage your customer orders</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary border-0"><i class="fas fa-download me-2"></i> Export</button>
            <select class="form-select border-0 bg-light w-auto">
                <option>All Status</option>
                <option>Pending</option>
                <option>Completed</option>
                <option>Cancelled</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="border-0 px-4 py-3">Order ID</th>
                    <th class="border-0 py-3">Customer</th>
                    <th class="border-0 py-3">Date</th>
                    <th class="border-0 py-3">Amount</th>
                    <th class="border-0 py-3">Status</th>
                    <th class="border-0 px-4 py-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($orders as $order)
                <tr>
                    <td class="px-4 py-3 fw-bold text-gold">#ORD-{{ $order->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name) }}&background=FFD700&color=000" class="rounded-circle me-2" width="30">
                            <span>{{ $order->user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $order->created_at->format('M d, Y, h:i A') }}</td>
                    <td class="fw-bold">₦{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <span class="badge 
                            {{ $order->status == 'completed' ? 'bg-success-subtle text-success' : '' }}
                            {{ $order->status == 'pending' ? 'bg-warning-subtle text-warning' : '' }}
                            {{ $order->status == 'confirmed' ? 'bg-info-subtle text-info' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-danger-subtle text-danger' : '' }}
                            px-3 text-capitalize">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-4 text-end">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-light btn-sm"><i class="fas fa-eye text-gold"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <p class="text-secondary mb-0">No orders found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
