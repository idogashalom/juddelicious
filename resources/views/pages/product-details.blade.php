@extends('layouts.app')

@section('content')
<section class="container py-5 my-5">
    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-md-6">
            <div class="card-premium p-2 mb-3">
                <img src="{{ $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/800x600?text=' . urlencode($product->name)) }}" 
                     class="img-fluid rounded-3 w-100">
            </div>
            @php
                // Mocking additional images for now as the schema doesn't support multiple images yet
                $placeholderImages = [
                    'https://images.unsplash.com/photo-1544025162-d76694265947?w=200',
                    'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=200',
                    'https://images.unsplash.com/photo-1623065422902-30a2ad299bb4?w=200'
                ];
            @endphp
            <div class="row g-3">
                <div class="col-3">
                    <img src="{{ $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/200x200?text=' . urlencode($product->name)) }}" 
                         class="img-fluid rounded-3 border-gold border-2 cursor-pointer shadow-sm">
                </div>
                @foreach($placeholderImages as $img)
                <div class="col-3">
                    <img src="{{ $img }}" class="img-fluid rounded-3 shadow-sm cursor-pointer">
                </div>
                @endforeach
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6">
            <div class="ps-md-4">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('menu') }}" class="text-secondary text-decoration-none">Menu</a></li>
                        <li class="breadcrumb-item active text-gold fw-bold">{{ $product->name }}</li>
                    </ol>
                </nav>

                <h1 class="display-4 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">{{ $product->name }}</h1>
                <div class="d-flex align-items-center mb-4">
                    <div class="text-warning me-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="text-secondary">(Verified Delicacy)</span>
                </div>

                <h2 class="text-gold fw-bold display-5 mb-4">₦{{ number_format($product->price) }}</h2>
                
                <p class="text-secondary fs-5 mb-5">{{ $product->description ?: 'No description available for this premium dish.' }}</p>

                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="d-flex flex-column gap-4 mb-5">
                        <div class="d-flex align-items-center gap-4">
                            <div class="input-group" style="width: 140px;">
                                <button type="button" class="btn btn-outline-secondary border-ash p-3 quantity-minus"><i class="fas fa-minus"></i></button>
                                <input type="text" name="quantity" class="form-control text-center fw-bold border-ash quantity-input" value="1">
                                <button type="button" class="btn btn-outline-secondary border-ash p-3 quantity-plus"><i class="fas fa-plus"></i></button>
                            </div>
                            <button type="submit" class="btn btn-gold flex-grow-1 py-3 fs-5 shadow-sm"><i class="fas fa-shopping-cart me-2"></i> Add to Cart</button>
                        </div>
                        <button type="submit" name="buy_now" value="1" class="btn btn-pink py-3 fs-5 shadow-sm">Buy Now</button>
                    </div>
                </form>

                <div class="pt-5 border-top">
                    <div class="row g-4 text-center">
                        <div class="col-4">
                            <i class="fas fa-truck text-gold fs-3 mb-2"></i>
                            <p class="small fw-bold mb-0">Fast Delivery</p>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-certificate text-gold fs-3 mb-2"></i>
                            <p class="small fw-bold mb-0">Premium Quality</p>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-leaf text-gold fs-3 mb-2"></i>
                            <p class="small fw-bold mb-0">Fresh Ingredients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($relatedProducts->count() > 0)
<!-- Related Products -->
<section class="bg-light py-5">
    <div class="container py-5">
        <h3 class="fw-bold mb-5" style="font-family: 'Playfair Display', serif;">You Might Also Like</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-md-3">
                <a href="{{ route('product-details', ['id' => $related->id]) }}" class="text-decoration-none">
                    <div class="card-premium h-100 overflow-hidden shadow-sm">
                        <img src="{{ $related->image_url ?: ($related->image ? asset('storage/' . $related->image) : 'https://via.placeholder.com/300x200?text=' . urlencode($related->name)) }}" 
                             class="w-100" style="height: 200px; object-fit: cover;">
                        <div class="p-3 text-center">
                            <h6 class="fw-bold mb-1 text-dark">{{ $related->name }}</h6>
                            <p class="text-gold fw-bold mb-0">₦{{ number_format($related->price) }}</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
    document.querySelector('.quantity-minus').addEventListener('click', function() {
        let input = document.querySelector('.quantity-input');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    });
    document.querySelector('.quantity-plus').addEventListener('click', function() {
        let input = document.querySelector('.quantity-input');
        input.value = parseInt(input.value) + 1;
    });
</script>
@endpush

@endsection
