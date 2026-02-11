@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-5">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="icon-box bg-primary-light text-primary" style="background: rgba(13, 110, 253, 0.1);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <span class="badge bg-success-light text-success rounded-pill">+12%</span>
            </div>
            <h6 class="text-secondary small fw-bold text-uppercase mb-1">Total Orders</h6>
            <h3 class="fw-bold mb-0">1,284</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="icon-box bg-success-light text-success" style="background: rgba(25, 135, 84, 0.1);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <span class="badge bg-success-light text-success rounded-pill">+8%</span>
            </div>
            <h6 class="text-secondary small fw-bold text-uppercase mb-1">Revenue</h6>
            <h3 class="fw-bold mb-0">₦12,850,000</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="icon-box bg-warning-light text-warning" style="background: rgba(255, 193, 7, 0.1);">
                    <i class="fas fa-users"></i>
                </div>
                <span class="badge bg-success-light text-success rounded-pill">+5%</span>
            </div>
            <h6 class="text-secondary small fw-bold text-uppercase mb-1">Customers</h6>
            <h3 class="fw-bold mb-0">842</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="icon-box bg-danger-light text-danger" style="background: rgba(220, 53, 69, 0.1);">
                    <i class="fas fa-star"></i>
                </div>
                <span class="badge bg-warning-light text-warning rounded-pill">4.8/5</span>
            </div>
            <h6 class="text-secondary small fw-bold text-uppercase mb-1">Avg Rating</h6>
            <h3 class="fw-bold mb-0">4.8</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart Placeholder -->
    <div class="col-lg-8">
        <div class="card-premium p-4 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Revenue Overview</h5>
                <select class="form-select w-auto border-0 bg-light small fw-bold">
                    <option>Last 7 Days</option>
                    <option>Last 30 Days</option>
                </select>
            </div>
            <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height: 350px; border: 2px dashed #e9ecef;">
                <div class="text-center text-secondary">
                    <div class="bg-white p-3 rounded-circle shadow-sm mb-3 d-inline-block">
                        <i class="fas fa-chart-line fs-2 text-gold"></i>
                    </div>
                    <p class="fw-bold mb-0">Sales Analytics</p>
                    <p class="small">Data will be available soon</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-lg-4">
        <div class="card-premium p-4 border-0 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Recent Orders</h5>
                <a href="{{ route('admin.orders') }}" class="text-gold small fw-bold text-decoration-none">See All</a>
            </div>
            <div class="vstack gap-3">
                @foreach ([
                    ['name' => 'John Doe', 'item' => 'Premium Burger', 'price' => '₦24,000', 'status' => 'Success'],
                    ['name' => 'Sarah Adam', 'item' => 'Golden Steak', 'price' => '₦85,000', 'status' => 'Pending'],
                    ['name' => 'Mike Ross', 'item' => 'Pasta Deluxe', 'price' => '₦42,000', 'status' => 'Success']
                ] as $order)
                <div class="d-flex align-items-center p-3 rounded-4 bg-light">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order['name']) }}&background=random" class="rounded-3 me-3" width="45">
                    <div class="flex-grow-1">
                        <h6 class="mb-0 fw-bold small">{{ $order['name'] }}</h6>
                        <p class="text-secondary smaller mb-0">{{ $order['item'] }} • {{ $order['price'] }}</p>
                    </div>
                    <div>
                        <span class="badge {{ $order['status'] == 'Success' ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill smaller">
                            {{ $order['status'] }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            <button class="btn btn-gold w-100 mt-4 py-3 shadow-sm">
                Generate Report
            </button>
        </div>
    </div>
</div>
@endsection
