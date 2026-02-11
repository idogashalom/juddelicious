@extends('layouts.app')

@section('title', 'My Dashboard')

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
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                                <i class="fas fa-th-large me-2"></i> Overview
                            </a>
                            <a href="{{ route('dashboard.orders') }}"
                                class="nav-link {{ request()->routeIs('dashboard.orders') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                                <i class="fas fa-shopping-bag me-2"></i> My Orders
                            </a>
                            <a href="{{ route('dashboard.profile') }}"
                                class="nav-link {{ request()->routeIs('dashboard.profile') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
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
                    <!-- Welcome Stat -->
                    <div
                        class="card-premium p-5 border-0 shadow-lg bg-dark text-white rounded-4 mb-4 position-relative overflow-hidden">
                        <div class="position-relative z-1">
                            <h2 class="fw-bold mb-2">Welcome back, {{ $user->name }}!</h2>
                            <p class="text-secondary mb-4">Ready for another delicious meal today?</p>
                            <div class="row g-4">
                                <div class="col-6 col-md-3">
                                    <p class="text-secondary small text-uppercase fw-bold mb-1">Total Orders</p>
                                    <h3 class="fw-bold text-gold">{{ $totalOrders }}</h3>
                                </div>
                                <div class="col-6 col-md-3">
                                    <p class="text-secondary small text-uppercase fw-bold mb-1">Loyalty Points</p>
                                    <h3 class="fw-bold text-gold">{{ number_format($totalOrders * 50) }}</h3>
                                </div>
                            </div>
                        </div>
                        <i class="fas fa-utensils position-absolute bottom-0 end-0 m-4 opacity-25"
                            style="font-size: 8rem; transform: rotate(-15deg);"></i>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card-premium p-4 border-0 shadow-sm rounded-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h5 class="fw-bold mb-0">Recent Orders</h5>
                            <a href="{{ route('dashboard.orders') }}"
                                class="text-gold fw-bold text-decoration-none small">View All</a>
                        </div>

                        <div class="vstack gap-3">
                            @forelse ($recentOrders as $order)
                                <div
                                    class="d-flex align-items-center justify-content-between p-3 rounded-4 bg-light border">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-white p-3 rounded-3 shadow-sm text-gold">
                                            <i class="fas fa-box fs-5"></i>
                                        </div>
                                        <div>
                                            <p class="fw-bold mb-0">Order #{{ $order->id }}</p>
                                            <p class="text-secondary small mb-0">Ordered on {{ $order->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <p class="fw-bold mb-1">₦{{ number_format($order->total_amount, 2) }}</p>
                                        <span
                                            class="badge rounded-pill px-3
                                            {{ $order->status == 'delivered' ? 'bg-success text-white' : 'bg-gold text-dark' }} small">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <p class="text-secondary">No orders yet.</p>
                                    <a href="{{ route('menu') }}" class="btn btn-gold btn-sm">Start Ordering</a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
