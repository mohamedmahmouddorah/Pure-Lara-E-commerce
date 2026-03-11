@extends('layouts.app')

@section('title', 'Shopping Cart - PureSoft')

@section('content')
<div class="py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 animate-fadeIn">
        <h2 class="mb-0"><i class="bi bi-cart3 me-2 text-primary"></i> Shopping Cart</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Continue Shopping</a>
    </div>

    @if(empty($items))
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <div class="empty-state">
                <i class="bi bi-cart-x empty-icon mb-4 float-3d-icon" style="font-size: 5rem; opacity: 0.2;"></i>
                <h4 class="mb-3">Your cart is empty</h4>
                <p class="mb-4 text-white-50">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Start Shopping Now</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <!-- Items List -->
            <div class="col-lg-8 animate-fadeInUp">
                <div class="glass-card-static p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="text-white-50">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    @php $p = $item['product']; @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $p->image ? asset('uploads/' . $p->image) : 'https://via.placeholder.com/80' }}"
                                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <h6 class="mb-1 fw-bold">{{ e($p->name) }}</h6>
                                                    <span class="text-white-50 small">Seller: {{ e($p->seller->username ?? '') }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-medium">{{ number_format($p->price, 2) }}</span> <small class="text-white-50">EGP</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                                <div class="qty-input-group qty-input-group-sm bg-transparent border-0">
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                           min="1" max="{{ $p->stock }}"
                                                           class="form-control form-control-sm text-center bg-secondary border-0"
                                                           onchange="this.form.submit()" style="width: 60px;">
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <span class="text-accent fw-bold">{{ number_format($item['subtotal'], 2) }}</span> <small class="text-white-50">EGP</small>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                                <button type="submit" class="btn btn-sm text-danger-emphasis p-2" title="Remove">
                                                    <i class="bi bi-trash3 fs-5"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Clear all items from your cart?')">
                            <i class="bi bi-cart-x me-1"></i> Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Column -->
            <div class="col-lg-4 animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="glass-card h-100">
                    <h4 class="mb-4 border-bottom border-white opacity-10 pb-3">Order Summary</h4>

                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Items Subtotal:</span>
                        <span>{{ number_format($total, 2) }} <small>EGP</small></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Shipping Estimate:</span>
                        <span class="text-success">Calculated next step</span>
                    </div>

                    <hr class="border-white opacity-10 my-4">

                    <div class="d-flex justify-content-between mb-4 align-items-end">
                        <h5 class="mb-0">Estimated Total:</h5>
                        <h4 class="mb-0 text-accent">{{ number_format($total, 2) }} <small>EGP</small></h4>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg w-100 py-3 mb-3">
                        Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <div class="text-center">
                        <small class="text-white-50"><i class="bi bi-shield-check me-1"></i> Secure Transaction Guarantee</small>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
