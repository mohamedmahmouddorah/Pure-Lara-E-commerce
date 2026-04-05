@extends('layouts.app')

@section('title', e($product->name) . ' - PureSoft')

@section('content')
<div class="py-5">
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6 animate-fadeIn">
            <div class="product-detail-image">
                @if($product->image)
                    <img src="http://localhost/PureSoft/E-commerce/uploads/{{ $p->image }}" alt="{{ e($product->name) }}" class="img-fluid">
                @else
                    <img src="https://via.placeholder.com/600x600/1e293b/f8fafc?text=No+Image" alt="No Image" class="img-fluid">
                @endif
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6 animate-fadeInUp">
            <div class="product-detail-info pb-4 border-bottom border-white opacity-10">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Shop</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('home', ['category' => $product->category_id]) }}">{{ e($product->category->name ?? '') }}</a></li>
                        <li class="breadcrumb-item active text-white-50" aria-current="page">{{ e($product->name) }}</li>
                    </ol>
                </nav>

                <h1 class="mb-3">{{ e($product->name) }}</h1>

                <div class="product-detail-price mb-4">
                    {{ number_format($product->price, 2) }} <small>EGP</small>
                </div>

                <div class="product-meta mb-4">
                    <div class="meta-item">
                        <i class="bi bi-person"></i> Seller: <strong>{{ e($product->seller->username ?? '') }}</strong>
                    </div>
                    @if($product->stock > 0)
                        <div class="meta-item">
                            <i class="bi bi-check-circle-fill text-success"></i> {{ $product->stock }} items in stock
                        </div>
                    @else
                        <div class="meta-item">
                            <i class="bi bi-x-circle-fill text-danger"></i> Out of stock
                        </div>
                    @endif
                    <div class="meta-item border-start border-white ps-3">
                        <i class="bi bi-calendar3"></i> Posted: {{ $product->created_at->format('M d, Y') }}
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="text-white-50 mb-2">Description</h5>
                    <p class="text-secondary">{!! nl2br(e($product->description)) !!}</p>
                </div>

                @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="mt-5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="redirect" value="{{ route('product.show', $product->id) }}">

                    <div class="d-flex align-items-center gap-3">
                        <div class="qty-input-group">
                            <button type="button" class="btn" onclick="decrement()">-</button>
                            <input type="number" name="quantity" id="qtyBox" value="1" min="1" max="{{ $product->stock }}">
                            <button type="button" class="btn" onclick="increment()">+</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1 py-3 px-4">
                            <i class="bi bi-cart-plus-fill fs-5"></i> Add to Cart
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-danger mt-5">
                    <i class="bi bi-info-circle me-2"></i> This product is currently unavailable.
                </div>
                @endif

                <div class="mt-4 pt-4 border-top border-white opacity-10">
                    <p class="mb-2 text-white-50 small">Need help? Contact the seller:</p>
                    <a href="tel:{{ $product->seller->phone ?? '' }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-telephone me-2"></i> {{ $product->seller->phone ?? '' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if(count($related) > 0)
    <div class="mt-5 pt-5 animate-fadeIn">
        <h3 class="mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-stars text-warning"></i> You Might Also Like
        </h3>
        <div class="row g-4">
            @foreach ($related as $rp)
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            @if($rp->image)
                                <img src="{{ env('SHARED_UPLOADS_URL') }}/{{ $rp->image }}" alt="{{ e($rp->name) }}">
                            @else
                                <img src="https://via.placeholder.com/400x300/1e293b/f8fafc?text=No+Image" alt="No Image">
                            @endif
                        </div>
                        <div class="product-body">
                            <h6 class="product-name text-truncate">
                                <a href="{{ route('product.show', $rp->id) }}">{{ e($rp->name) }}</a>
                            </h6>
                            <div class="product-price fs-6">
                                {{ number_format($rp->price, 2) }} <small>EGP</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
const qtyBox = document.getElementById('qtyBox');
const maxStock = {{ $product->stock }};

function increment() {
    if (parseInt(qtyBox.value) < maxStock) {
        qtyBox.value = parseInt(qtyBox.value) + 1;
    }
}

function decrement() {
    if (parseInt(qtyBox.value) > 1) {
        qtyBox.value = parseInt(qtyBox.value) - 1;
    }
}
</script>
@endpush
