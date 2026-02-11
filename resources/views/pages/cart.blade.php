@extends('layouts.app')

@section('content')
<section class="container py-5 my-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5" style="font-family: 'Playfair Display', serif;">Shopping <span class="text-gold">Cart</span></h1>
        <p class="text-secondary">Review your selection of premium delicacies</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card-premium p-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th class="border-0 text-secondary small text-uppercase">Product</th>
                                <th class="border-0 text-secondary small text-uppercase">Price</th>
                                <th class="border-0 text-secondary small text-uppercase">Quantity</th>
                                <th class="border-0 text-secondary small text-uppercase text-end">Total</th>
                                <th class="border-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0 @endphp
                            @forelse($cart as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <tr>
                                    <td class="py-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $details['image']) }}" 
                                                 onerror="this.src='{{ $details['image'] ?: 'https://via.placeholder.com/100?text=' . urlencode($details['name']) }}'"
                                                 class="rounded-3 me-3" width="70">
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $details['name'] }}</h6>
                                                <small class="text-secondary">{{ $details['category'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₦{{ number_format($details['price']) }}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" name="quantity" value="{{ $details['quantity'] - 1 }}" class="btn btn-outline-secondary border-ash" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                                <input type="text" class="form-control text-center fw-bold border-ash" value="{{ $details['quantity'] }}" readonly>
                                                <button type="submit" name="quantity" value="{{ $details['quantity'] + 1 }}" class="btn btn-outline-secondary border-ash">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold">₦{{ number_format($details['price'] * $details['quantity']) }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-times"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <h4 class="text-secondary">Your cart is empty</h4>
                                        <a href="{{ route('menu') }}" class="btn btn-gold mt-3">Browse Menu</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('menu') }}" class="btn btn-outline-dark px-4"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                </div>
            </div>
        </div>

        @if(count($cart) > 0)
        <div class="col-lg-4">
            <div class="card-premium p-4 shadow-lg border-gold border-2">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Subtotal</span>
                    <span class="fw-bold">₦{{ number_format($total) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Tax (5%)</span>
                    <span class="fw-bold">₦{{ number_format($total * 0.05) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-secondary">Delivery</span>
                    <span class="text-success fw-bold">Free</span>
                </div>
                <hr class="mb-4">
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Total</h5>
                    <h4 class="fw-bold text-gold">₦{{ number_format($total * 1.05) }}</h4>
                </div>
                <a href="{{ route('checkout') }}" class="btn btn-gold w-100 py-3 fw-bold fs-5 shadow-sm">Proceed to Checkout</a>
                
                <div class="mt-4 pt-4 border-top">
                    <p class="small text-secondary text-center mb-0"><i class="fas fa-lock me-2"></i> Secure Checkout Guaranteed</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
