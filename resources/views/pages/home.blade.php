@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section py-5 mb-5"
        style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=1600'); background-size: cover; background-position: center; min-height: 80vh; display: flex; align-items: center; color: white;">
        <div class="container text-center">
            <h1 class="display-1 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Golden Taste, <span
                    class="text-gold">Premium</span> Experience</h1>
            <p class="lead mb-5 fs-4">Discover the art of fine dining with our signature golden-themed menu crafted by
                world-class chefs.</p>
            {{-- <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('menu') }}" class="btn btn-gold btn-lg px-5 py-3 text-white">Explore Menu</a>
            <a href="{{ route('events') }}" class="btn btn-pink btn-lg px-5 py-3 text-white">Book Event</a>
        </div> --}}
        </div>
    </section>

    <!-- Featured Products -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-gold fw-bold text-uppercase">Chef's Selection</h6>
            <h2 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Featured Masterpieces</h2>
            <div class="mx-auto bg-gold mt-3" style="width: 80px; height: 4px;"></div>
        </div>

        <div class="row g-4">
            @foreach ($featuredProducts as $product)
                <div class="col-md-4">
                    <div
                        class="card-premium h-100 overflow-hidden {{ $loop->iteration == 2 ? 'shadow-lg border-gold' : '' }}">
                        @php
                            $imageUrl = $product->image_url 
                                ?: ($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/500x350?text=' . urlencode($product->name));
                        @endphp
                        <img src="{{ $imageUrl }}" class="w-100" style="height: 250px; object-fit: cover;">
                        <div class="p-4 text-center">
                            <h4 class="fw-bold mb-2">{{ $product->name }}</h4>
                            <p class="text-secondary">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</p>
                            <h5 class="text-gold fw-bold mb-3">₦{{ number_format($product->price) }}</h5>
                            <a href="{{ route('product-details', ['id' => $product->id]) }}"
                                class="btn {{ $loop->iteration == 2 ? 'btn-gold' : 'btn-outline-dark' }} rounded-pill px-4">
                                {{ $loop->iteration == 2 ? 'Order Now' : 'View Details' }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            @if (collect($featuredProducts)->isEmpty())
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">No featured products available at the moment.</p>
                    <a href="{{ route('menu') }}" class="btn btn-gold rounded-pill px-4">Browse Full Menu</a>
                </div>
            @endif
        </div>
    </section>

    <!-- Promotional Banner -->
    <section class="bg-ash py-5 my-5" style="background-color: #f4f4f4;">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="display-6 fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Planning a <span
                            class="text-gold">Private Event</span>?</h2>
                    <p class="text-secondary mb-5 fs-5">From corporate dinners to wedding celebrations, we provide the
                        ultimate premium experience for your guests.</p>
                    {{-- <a href="{{ route('events') }}" class="btn btn-pink px-5 py-3">Request a Quote</a> --}}
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=800"
                        class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section in layout, so skipping here -->
@endsection
