@extends('layouts.app')

@section('title', 'Add Product - PureSoft')

@section('content')
<div class="py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card animate-fadeInUp">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3><i class="bi bi-plus-circle me-2 text-primary"></i> Add New Product</h3>
                    <a href="{{ route('my-products') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to My Shop</a>
                </div>

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" placeholder="e.g. Wireless Gaming Mouse" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ e($cat->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Price (EGP)</label>
                            <input type="number" step="0.01" class="form-control" name="price" placeholder="0.00" value="{{ old('price') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stock Qty</label>
                            <input type="number" class="form-control" name="stock" placeholder="10" value="{{ old('stock') }}" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" placeholder="Describe your product details, features, etc.">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Product Image</label>
                            <div class="file-upload-wrapper" onclick="document.getElementById('productImage').click()">
                                <i class="bi bi-image upload-icon"></i>
                                <div class="upload-text">
                                    <p class="mb-1">Click to <span>upload product image</span> or drag and drop</p>
                                    <p class="text-white-50 fs-xs mb-0">PNG, JPG or WebP (Max 5MB)</p>
                                </div>
                                <input type="file" name="image" id="productImage" accept="image/*" required
                                    onchange="previewImage(this)"
                                    onclick="event.stopPropagation()"> 
                            </div>
                            <div id="imagePreview" class="text-center d-none">
                                <img src="" alt="Preview" class="mt-3">
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                <i class="bi bi-cloud-arrow-up me-2"></i> List Product for Sale
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const previewContainer = document.getElementById('imagePreview');
    const previewImg = previewContainer.querySelector('img');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
