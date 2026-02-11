@extends('layouts.app')

@section('content')
<section class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-premium p-5 shadow-lg">
                <div class="text-center mb-5">
                    <h2 class="fw-bold" style="font-family: 'Playfair Display', serif;">Track Your <span class="text-gold">Order</span></h2>
                    <p class="text-secondary">Enter your order ID to see the current status</p>
                </div>

                <div class="row g-3 mb-5 justify-content-center">
                    <div class="col-md-8">
                        <input type="text" class="form-control p-3 border-ash" placeholder="Order ID (e.g. JUD-94285)">
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-gold w-100 p-3 fw-bold">Track Now</button>
                    </div>
                </div>

                <!-- Status Timeline -->
                <div class="px-md-5">
                    <div class="d-flex mb-5 position-relative">
                        <div class="bg-gold p-3 rounded-circle me-4 shadow-sm" style="z-index: 2;">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Order Received</h6>
                            <small class="text-secondary">Jan 22, 2024 - 10:30 AM</small>
                        </div>
                        <div class="position-absolute h-100 bg-gold" style="width: 2px; left: 24px; top: 20px; z-index: 1;"></div>
                    </div>
                    <div class="d-flex mb-5 position-relative">
                        <div class="bg-gold p-3 rounded-circle me-4 shadow-sm" style="z-index: 2;">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Preparing Your Food</h6>
                            <small class="text-secondary">Jan 22, 2024 - 10:45 AM</small>
                        </div>
                        <div class="position-absolute h-100 bg-gold" style="width: 2px; left: 24px; top: 20px; z-index: 1;"></div>
                    </div>
                    <div class="d-flex mb-5 position-relative">
                        <div class="bg-light border p-3 rounded-circle me-4" style="z-index: 2;">
                            <i class="fas fa-truck text-secondary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-secondary">Out for Delivery</h6>
                            <small class="text-muted">Estimated: 11:15 AM</small>
                        </div>
                        <div class="position-absolute h-100 bg-light border" style="width: 2px; left: 24px; top: 20px; z-index: 1;"></div>
                    </div>
                    <div class="d-flex position-relative">
                        <div class="bg-light border p-3 rounded-circle me-4" style="z-index: 2;">
                            <i class="fas fa-home text-secondary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-secondary">Delivered</h6>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
