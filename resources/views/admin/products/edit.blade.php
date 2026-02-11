@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-premium p-5">
            <div class="mb-4">
                <h5 class="fw-bold mb-0">Edit Product</h5>
                <p class="text-secondary">Update the information for <strong>{{ $product->name }}</strong>.</p>
            </div>

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" name="name" class="form-control p-3 border-0 bg-light" value="{{ $product->name }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select p-3 border-0 bg-light" required>
                            <option value="Rice" {{ $product->category == 'Rice' ? 'selected' : '' }}>Rice</option>
                            <option value="Stews" {{ $product->category == 'Stews' ? 'selected' : '' }}>Stews</option>
                            <option value="Soups" {{ $product->category == 'Soups' ? 'selected' : '' }}>Soups</option>
                            <option value="Burgers" {{ $product->category == 'Burgers' ? 'selected' : '' }}>Burgers</option>
                            <option value="Steaks" {{ $product->category == 'Steaks' ? 'selected' : '' }}>Steaks</option>
                            <option value="Desserts" {{ $product->category == 'Desserts' ? 'selected' : '' }}>Desserts</option>
                            <option value="Drinks" {{ $product->category == 'Drinks' ? 'selected' : '' }}>Drinks</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price (₦)</label>
                        <input type="number" name="price" step="0.01" class="form-control p-3 border-0 bg-light" value="{{ $product->price }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select p-3 border-0 bg-light" required>
                            <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control p-3 border-0 bg-light" rows="4">{{ $product->description }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Image (File Upload)</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded" style="width: 100px;">
                                <p class="small text-muted mb-0">Current local image</p>
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control p-3 border-0 bg-light">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Image URL (Optional)</label>
                        @if($product->image_url)
                            <div class="mb-2">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded" style="width: 100px;">
                                <p class="small text-muted mb-0">Current image URL</p>
                            </div>
                        @endif
                        <input type="url" name="image_url" class="form-control p-3 border-0 bg-light" value="{{ $product->image_url }}" placeholder="https://example.com/image.jpg">
                        <small class="text-secondary">If URL is provided, it will be used instead of the uploaded file.</small>
                    </div>

                    <div class="col-md-12 d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-gold flex-grow-1 p-3">Update Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light flex-grow-1 p-3 border">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
