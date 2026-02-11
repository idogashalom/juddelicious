@extends('layouts.admin')

@section('title', 'Add New Product')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-premium p-5">
            <div class="mb-4">
                <h5 class="fw-bold mb-0">Product Details</h5>
                <p class="text-secondary">Fill in the information below to add a new product to your menu.</p>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Name</label>
                        <input type="text" name="name" class="form-control p-3 border-0 bg-light" placeholder="e.g. Golden Wagyu Burger" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select p-3 border-0 bg-light" required>
                            <option value="" selected disabled>Choose Category</option>
                            <option value="Rice">Rice</option>
                            <option value="Stews">Stews</option>
                            <option value="Soups">Soups</option>
                            <option value="Burgers">Spags</option>
                            <option value="Steaks">Steaks</option>
                            <option value="Desserts">Desserts</option>
                            <option value="Drinks">Drinks</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Price (₦)</label>
                        <input type="number" name="price" step="0.01" class="form-control p-3 border-0 bg-light" placeholder="0.00" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select p-3 border-0 bg-light" required>
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control p-3 border-0 bg-light" rows="4" placeholder="Describe the product..."></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Image (File Upload)</label>
                        <input type="file" name="image" class="form-control p-3 border-0 bg-light">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Product Image URL (Optional)</label>
                        <input type="url" name="image_url" class="form-control p-3 border-0 bg-light" placeholder="https://example.com/image.jpg">
                        <small class="text-secondary">If URL is provided, it will be used instead of the uploaded file.</small>
                    </div>

                    <div class="col-md-12 d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-gold flex-grow-1 p-3">Save Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light flex-grow-1 p-3 border">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
