@extends('layouts.app')

@section('title', 'Edit Product - PureSoft')

@section('content')
<div class="py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 animate-fadeInUp">
            <div class="glass-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Product</h3>
                    <a href="{{ route('my-products') }}" class="btn btn-outline-light btn-sm">Cancel</a>
                </div>

                <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" value="{{ e($product->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ e($cat->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Price (EGP)</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="{{ $product->price }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" value="{{ $product->stock }}" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description">{{ e($product->description) }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Replace Image (Optional)</label>
                            <div class="d-flex align-items-center gap-4">
                                <img src="{{ env('SHARED_UPLOADS_URL') }}/{{ $product->image ?: 'https://via.placeholder.com/100' }}" alt="{{ e($product->name) }}"
                                     class="rounded border border-white border-opacity-10" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="file-upload-wrapper flex-grow-1 py-4" onclick="document.getElementById('productImage').click()">
                                    <i class="bi bi-cloud-upload upload-icon fs-2"></i>
                                    <div class="upload-text">Click to change</div>
                                    <input type="file" name="image" id="productImage" accept="image/*" class="d-none">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 my-3">
                            <div class="form-check form-switch glass-card-static p-3 border-0 bg-secondary bg-opacity-25 d-flex align-items-center gap-2">
                                <label class="form-check-label flex-grow-1" for="is_active">Product Visibility (Active/Publicly visible)</label>
                                <input class="form-check-input ms-0" type="checkbox" name="is_active" id="is_active" {{ $product->is_active ? 'checked' : '' }}>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">Update Product Details</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
