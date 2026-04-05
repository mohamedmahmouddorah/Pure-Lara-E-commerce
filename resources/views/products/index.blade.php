@extends('layouts.app')

@section('title', 'PureSoft E-commerce - Shop')

@section('content')
<!-- Hero Section -->
<section class="hero-section animate-fadeIn">
    <div class="container">
        <h1>Premium Quality Products</h1>
        <p>Discover the best deals from verified sellers. Secure, fast, and elegant.</p>

        <div class="search-wrapper mb-4">
            <form action="{{ route('home') }}" method="GET">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ e($search) }}">
                <button type="submit" class="btn-search">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>

        <ul class="category-pills">
            <li><a href="{{ route('home') }}" class="pill {{ $categoryId == 0 ? 'active' : '' }}">All Products</a></li>
            @foreach ($categories as $cat)
                <li>
                    <a href="{{ route('home', ['category' => $cat->id]) }}" class="pill {{ $categoryId == $cat->id ? 'active' : '' }}">
                        <i class="bi {{ $cat->icon }} me-1"></i> {{ e($cat->name) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- Product Grid -->
<section class="mb-5 py-3">
    <div class="row g-4">
        @if($products->isEmpty())
            <div class="col-12 text-center py-5 empty-state animate-fadeIn">
                <i class="bi bi-inbox empty-icon"></i>
                <h4>No products found</h4>
                <p>Try changing your search or category filter.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">Browse All Products</a>
            </div>
        @else
            @foreach ($products as $p)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            @if($p->image)
                                <img src="{{ env('SHARED_UPLOADS_URL') }}/{{ $p->image }}" alt="{{ e($p->name) }}">
                            @else
                                <img src="https://via.placeholder.com/400x300/1e293b/f8fafc?text=No+Image" alt="No Image">
                            @endif

                            @if($p->created_at && $p->created_at->gt(now()->subDays(7)))
                                <span class="product-badge badge-new">NEW</span>
                            @endif
                        </div>
                        <div class="product-body">
                            <span class="product-category">{{ e($p->category->name ?? '') }}</span>
                            <h5 class="product-name">
                                <a href="{{ route('product.show', $p->id) }}">{{ e($p->name) }}</a>
                            </h5>
                            <p class="product-seller">By <span class="text-white-50">{{ e($p->seller->username ?? '') }}</span></p>

                            <div class="product-footer">
                                <div class="product-price">
                                    {{ number_format($p->price, 2) }} <small>EGP</small>
                                </div>
                                <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <input type="hidden" name="redirect" value="{{ route('home') }}">
                                    <button type="submit" class="btn btn-cart" title="Add to Cart">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
