@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="row align-items-center mb-5 g-3">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1">Product Catalog</h4>
        <p class="text-secondary small mb-0">Total <span class="text-gold fw-bold">{{ $products->count() }}</span> products currently in your menu</p>
    </div>
    <div class="col-md-6 text-md-end">
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-md-end">
            <div class="input-group shadow-sm rounded-3 overflow-hidden border-0" style="max-width: 300px;">
                <span class="input-group-text bg-white border-0"><i class="fas fa-search text-secondary"></i></span>
                <input type="text" class="form-control border-0 small" placeholder="Search products...">
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-gold shadow-sm px-4">
                <i class="fas fa-plus me-2"></i> Add New Product
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    @foreach($products as $product)
    <!-- Product Item -->
    <div class="col-md-3">
        <div class="card-premium h-100 overflow-hidden border-0 shadow-sm rounded-4">
            <div class="position-relative">
                <img src="{{ $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/500x350?text=' . urlencode($product->name)) }}" 
                     class="w-100" style="height: 200px; object-fit: cover;">
                <span class="position-absolute top-0 end-0 m-3 badge bg-gold text-dark fw-bold px-3 py-2 rounded-pill shadow-sm">₦{{ number_format($product->price) }}</span>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 text-truncate" style="max-width: 150px;">{{ $product->name }}</h6>
                    <span class="badge {{ $product->status == 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} smaller rounded-pill text-capitalize">{{ $product->status }}</span>
                </div>
                <p class="text-secondary smaller mb-4 line-clamp-2">{{ Str::limit($product->description, 60) }}</p>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="text-secondary smaller fw-bold"><i class="fas fa-utensils me-1 text-gold"></i> {{ $product->category }}</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-light btn-sm rounded-3 shadow-sm border"><i class="fas fa-edit text-gold"></i></a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm rounded-3 shadow-sm border" onclick="return confirm('Are you sure?')"><i class="fas fa-trash text-danger"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <div class="col-md-3">
        <div class="card-premium h-100 overflow-hidden border-2 border-dashed d-flex align-items-center justify-content-center bg-transparent shadow-none rounded-4" style="border: 2px dashed #d1d1d1; min-height: 400px;">
            <a href="{{ route('admin.products.create') }}" class="text-decoration-none text-center p-5 group">
                <div class="bg-gold rounded-circle d-inline-flex p-4 mb-3 transition-all" style="width: 70px; height: 70px; align-items: center; justify-content: center; box-shadow: 0 8px 15px rgba(227, 160, 52, 0.2);">
                    <i class="fas fa-plus fs-3 text-white"></i>
                </div>
                <h6 class="text-secondary fw-bold">New Product</h6>
                <p class="text-secondary smaller mb-0">Add a dish to the menu</p>
            </a>
        </div>
    </div>
</div>
@endsection
