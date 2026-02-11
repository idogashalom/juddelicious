@extends('layouts.app')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-ash" style="background: #fcfcfc;">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Our <span class="text-gold">Exquisite</span> Menu</h1>
        <p class="text-secondary lead mx-auto" style="max-width: 700px;">Explore our carefully curated selection of premium dishes, prepared with the finest ingredients and a touch of love</p>
    </div>
</section>


<!-- Menu Filters -->
<div class="container mb-5">
    <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="{{ route('menu', ['category' => 'All']) }}" 
           class="btn {{ ($category == 'All' || !$category) ? 'btn-gold' : 'btn-outline-secondary' }} px-4 rounded-pill">
           All Items
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('menu', ['category' => $cat]) }}" 
               class="btn {{ $category == $cat ? 'btn-gold' : 'btn-outline-secondary' }} px-4 rounded-pill">
               {{ $cat }}
            </a>
        @endforeach
    </div>
</div>

<!-- Menu Grid -->
<section class="container py-5">
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-4">
            <div class="card-premium h-100 border-gold shadow-sm overflow-hidden">

                <div class="position-relative">
                    <img src="{{ $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/500x350?text=' . urlencode($product->name)) }}"
                         class="w-100"
                         style="height: 250px; object-fit: cover;">

                    <span class="position-absolute top-0 end-0 m-3 badge bg-gold text-dark fs-6">
                        ₦{{ number_format($product->price) }}
                    </span>
                </div>

                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">{{ $product->name }}</h5>
                        <div class="text-warning small">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <p class="text-secondary small mb-4">
                        {{ Str::limit($product->description, 100) }}
                    </p>

                    <div class="d-flex gap-2">
                        <a href="{{ route('product-details', ['id' => $product->id]) }}"
                           class="btn btn-outline-dark flex-grow-1">
                            View Details
                        </a>
                        <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-gold">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h3 class="text-secondary">No products found in this category.</h3>
            <a href="{{ route('menu') }}" class="btn btn-gold mt-3">View All Products</a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5 pt-4">
        {{ $products->appends(['category' => $category])->links() }}
    </div>
</section>

@endsection
