@extends('layouts.app')

@section('content')
    <section class="container py-5 my-5">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="card-premium p-4 mb-4">
                    <h4 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Shipping Information</h4>
                    <form action="{{ route('payment.process') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">First Name</label>
                                <input type="text" name="first_name" class="form-control p-3 border-0 bg-light"
                                    placeholder="John" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Last Name</label>
                                <input type="text" name="last_name" class="form-control p-3 border-0 bg-light"
                                    placeholder="Doe" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Email Address</label>
                                <input type="email" name="email" class="form-control p-3 border-0 bg-light"
                                    placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">Street Address</label>
                                <input type="text" name="address" class="form-control p-3 border-0 bg-light"
                                    placeholder="123 Luxury Lane" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">City</label>
                                <input type="text" name="city" class="form-control p-3 border-0 bg-light"
                                    placeholder="Abuja" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Phone Number</label>
                                <input type="tel" name="phone" class="form-control p-3 border-0 bg-light"
                                    placeholder="+234 806 123 4567" required>
                            </div>
                        </div>

                        <h4 class="fw-bold my-5" style="font-family: 'Playfair Display', serif;">Payment Method</h4>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="card border-gold border-2 p-3 bg-light mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="creditCard"
                                            value="credit_card" checked>
                                        <label
                                            class="form-check-label d-flex justify-content-between align-items-center w-100"
                                            for="creditCard">
                                            <span class="fw-bold">Credit / Debit Card</span>
                                            <div>
                                                <i class="fab fa-cc-visa text-secondary fs-4 me-2"></i>
                                                <i class="fab fa-cc-mastercard text-secondary fs-4"></i>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="card border-gold border-2 p-3 bg-light">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method"
                                            id="bankTransfer" value="bank_transfer">
                                        <label
                                            class="form-check-label d-flex justify-content-between align-items-center w-100"
                                            for="bankTransfer">
                                            <span class="fw-bold">Bank Transfer</span>
                                            <i class="fas fa-university text-secondary fs-4"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Credit Card Details -->
                            <div id="creditCardDetails" class="payment-details">
                                <div class="row">
                                    <div class="col-12 mt-4">
                                        <label class="form-label small fw-bold text-secondary">Card Number</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control p-3 border-0 bg-light"
                                                placeholder="0000 0000 0000 0000">
                                            <span class="input-group-text border-0 bg-light"><i
                                                    class="fas fa-lock text-secondary"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label class="form-label small fw-bold text-secondary">Expiry Date</label>
                                        <input type="text" class="form-control p-3 border-0 bg-light"
                                            placeholder="MM / YY">
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label class="form-label small fw-bold text-secondary">CVV</label>
                                        <input type="text" class="form-control p-3 border-0 bg-light" placeholder="123">
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Transfer Details -->
                            <div id="bankTransferDetails" class="payment-details mt-4 d-none">
                                <div class="alert alert-info border-0 shadow-sm p-4">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-university me-2"></i> Bank Transfer Details
                                    </h6>
                                    <p class="mb-1"><strong>Account Name:</strong> Juddelicious Limited</p>
                                    <p class="mb-1"><strong>Bank Name:</strong> GTBank</p>
                                    <p class="mb-0"><strong>Account Number:</strong> 0123456789</p>
                                    <hr>
                                    <small>Please transfer the exact total amount and your order will be confirmed manually
                                        by our team.</small>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold fs-5 mt-5 shadow-sm">Place Your
                            Order</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-premium p-4 sticky-top" style="top: 100px;">
                    <h4 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Order Review</h4>
                    <div class="mb-4">
                        @foreach ($cart as $id => $item)
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ asset('storage/' . $item['image']) }}"
                                    onerror="this.src='{{ $item['image'] ?: 'https://via.placeholder.com/100?text=' . urlencode($item['name']) }}'"
                                    class="rounded me-3" width="60">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold">{{ $item['name'] }}</h6>
                                    <small class="text-secondary">Qty: {{ $item['quantity'] }}</small>
                                </div>
                                <span
                                    class="fw-bold text-gold">₦{{ number_format($item['price'] * $item['quantity']) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <hr class="mb-4">
                    <div class="input-group mb-4">
                        <input type="text" class="form-control border-ash p-3" placeholder="Promo Code">
                        <button class="btn btn-outline-dark px-4">Apply</button>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <span class="fw-bold">₦{{ number_format($total) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Tax (5%)</span>
                        <span class="fw-bold">₦{{ number_format($total * 0.05) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Shipping</span>
                        <span class="text-success fw-bold">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                        <h5 class="fw-bold">Total</h5>
                        <h4 class="fw-bold text-gold">₦{{ number_format($total * 1.05) }}</h4>
                    </div>

                    <div class="alert alert-warning mt-4 border-0 small">
                        <i class="fas fa-info-circle me-2"></i> Your order is eligible for free premium delivery.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
            const creditCardDetails = document.getElementById('creditCardDetails');
            const bankTransferDetails = document.getElementById('bankTransferDetails');

            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    if (this.value === 'credit_card') {
                        creditCardDetails.classList.remove('d-none');
                        bankTransferDetails.classList.add('d-none');
                    } else if (this.value === 'bank_transfer') {
                        creditCardDetails.classList.add('d-none');
                        bankTransferDetails.classList.remove('d-none');
                    }
                });
            });
        });
    </script>
@endsection
