@extends('layouts.app')

@section('title', 'My Orders - PureSoft')

@section('content')
<div class="py-5">
    <div class="mb-5 animate-fadeIn">
        <h2><i class="bi bi-box-seam me-2 text-primary"></i> My Orders</h2>
        <p class="text-white-50">Track your purchases and order status.</p>
    </div>

    @if(count($orders) == 0)
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <i class="bi bi-clipboard-x fs-1 opacity-20 mb-3"></i>
            <h4>No orders yet</h4>
            <p class="text-white-50">Start shopping and place your first order!</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Browse Products</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($orders as $o)
                <div class="col-12 animate-fadeInUp">
                    <div class="glass-card p-0 overflow-hidden">
                        <div class="p-4 bg-secondary bg-opacity-25 d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Order ID</span>
                                <h5 class="mb-0 fs-6">#{{ $o->id }}</h5>
                            </div>
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Date</span>
                                <h5 class="mb-0 fs-6">{{ $o->created_at->format('M d, Y') }}</h5>
                            </div>
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Total</span>
                                <h5 class="mb-0 fs-6 text-accent">{{ number_format($o->total, 2) }} EGP</h5>
                            </div>
                            <div>
                                <span class="status-badge status-{{ $o->status }}">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem"></i>
                                    {{ ucfirst($o->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <tbody class="border-0">
                                        @foreach ($o->items as $item)
                                            <tr>
                                                <td class="ps-0 border-0" style="width: 60px;">
                                                    <img src="{{ $item->product && $item->product->image ? asset('uploads/' . $item->product->image) : 'https://via.placeholder.com/60' }}"
                                                         class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                </td>
                                                <td class="border-0">
                                                    <div class="fw-bold">{{ e($item->product->name ?? 'Deleted Product') }}</div>
                                                    <span class="text-white-50 small">Quantity: {{ $item->quantity }}</span>
                                                </td>
                                                <td class="text-end pe-0 border-0">
                                                    <span class="fw-medium">{{ number_format($item->price * $item->quantity, 2) }}</span> <small>EGP</small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3 pt-3 border-top border-white border-opacity-10 d-flex justify-content-between">
                                <span class="text-white-50 small">Shipping Address: {{ e($o->shipping_address) }}</span>
                                <span class="text-white-50 small">Payment: {{ strtoupper(str_replace('_', ' ', $o->payment_method)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
