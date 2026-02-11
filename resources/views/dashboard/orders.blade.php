@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card-premium p-4 border-0 shadow-sm text-center">
                    <div class="mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=FFD700&color=000"
                                class="rounded-circle mb-3 border border-4 border-white shadow-sm" width="100">
                            <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                            <p class="text-secondary small">Member since {{ Auth::user()->created_at->format('Y') }}</p>
                    </div>
                    
                    <div class="nav flex-column nav-pills gap-2 text-start">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                            <i class="fas fa-th-large me-2"></i> Overview
                        </a>
                        <a href="{{ route('dashboard.orders') }}" class="nav-link {{ request()->routeIs('dashboard.orders') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                            <i class="fas fa-shopping-bag me-2"></i> My Orders
                        </a>
                        <a href="{{ route('dashboard.profile') }}" class="nav-link {{ request()->routeIs('dashboard.profile') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                            <i class="fas fa-user-cog me-2"></i> Profile Settings
                        </a>
                        <hr class="my-3">
                        <a href="#" class="nav-link text-danger fw-bold p-3 rounded-3">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="card-premium p-4 border-0 shadow-sm rounded-4">
                    <h3 class="fw-bold mb-4">Order History</h3>
                    
                    <div class="vstack gap-4">
                        @forelse($orders as $order)
                        <div class="border rounded-4 p-4 hover-shadow transition-all bg-white">
                            <div class="row align-items-center g-4">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-4">
                                        <div class="bg-light p-3 rounded-4 text-gold">
                                            <i class="fas fa-box fs-2"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold mb-1">Order #{{ $order->id }}</h5>
                                            <p class="text-secondary small mb-0">{{ $order->created_at->format('M d, Y') }} • {{ $order->items->count() }} Items</p>
                                            @if($order->delivery_code)
                                            <p class="text-gold small mb-0 fw-bold">Code: {{ $order->delivery_code }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-md-end gap-5">
                                        <div class="text-md-end">
                                            <h4 class="fw-black mb-1">₦{{ number_format($order->total_amount, 2) }}</h4>
                                            <span class="badge rounded-pill px-3 py-2 small
                                                {{ $order->status == 'delivered' ? 'bg-success-subtle text-success' : '' }}
                                                {{ $order->status == 'pending' ? 'bg-gold text-dark' : '' }}
                                                {{ $order->status == 'confirmed' ? 'bg-info-subtle text-info' : '' }}
                                                {{ $order->status == 'cancelled' ? 'bg-danger-subtle text-danger' : '' }}
                                            ">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                        @if($order->delivery_code)
                                        <a href="{{ route('order.track', $order->delivery_code) }}" class="btn btn-gold rounded-pill px-4">
                                            Track
                                        </a>
                                        @else
                                        <button class="btn btn-light rounded-circle p-3" disabled>
                                            <i class="fas fa-chevron-right text-secondary"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag fs-1 text-light mb-3"></i>
                            <h5 class="text-secondary">No orders yet.</h5>
                            <a href="{{ route('menu') }}" class="btn btn-gold mt-3">Start Ordering</a>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
