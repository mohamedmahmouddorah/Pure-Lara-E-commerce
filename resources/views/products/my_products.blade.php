@extends('layouts.app')

@section('title', 'My Products - PureSoft')

@section('content')

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .table { color: white !important; }
    .text-bright { color: #ffffff !important; font-weight: 600; }
    .table-responsive {
        border-radius: 15px;
        overflow-x: auto;
    }
</style>
<div class="py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 animate-fadeIn">
        <div>
            <h2><i class="bi bi-grid me-2 text-primary"></i> My Shop Dashboard</h2>
            <p class="text-white-50">Manage your product listings and view sales stats.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg"><i class="bi bi-plus-lg me-1"></i> Add New Product</a>
    </div>

    @if(count($products) == 0)
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <i class="bi bi-shop fs-1 opacity-20 mb-3"></i>
            <h4>No products listed yet</h4>
            <p class="text-white-50">Start selling today by listing your first product.</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">Add My First Product</a>
        </div>
    @else
      <div class="glass-card p-0 overflow-hidden animate-fadeInUp">
    <div class="table-responsive">
        <table class="table mb-0 align-middle text-white" style="min-width: 800px;">
            <thead>
                <tr class="text-white-50">
                    <th class="ps-4">Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Sales</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                 <img src="{{ $p->image ? asset('uploads/' . $p->image) : 'https://via.placeholder.com/60' }}"

                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">

                                        <div class="fw-bold fs-sm">{{ e($p->name) }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-10">
                                {{ $p->category->name ?? 'General' }}
                            </span>
                        </td>
                        <td class="fw-bold fs-sm">
                            {{ number_format($p->price, 2) }} <small class="text-white-50">EGP</small>
                        </td>
                        <td>
                            @if($p->stock <= 5)
                                <span class="fw-bold fs-sm text-danger">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $p->stock }}
                                </span>
                            @else
                                <span class="fw-bold fs-sm">{{ $p->stock }}</span>
                            @endif
                        </td>
                        <td class="fw-bold fs-sm">{{ $p->sales_count ?? 0 }} units</td>
                        <td>
                            @if($p->is_active)
                                <span class="badge rounded-pill bg-success bg-opacity-25 text-success border border-success border-opacity-10">Active</span>
                            @else
                                <span class="badge rounded-pill bg-danger bg-opacity-25 text-danger border border-danger border-opacity-10">Inactive</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="btn-group gap-2">
                                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-outline-info border-opacity-25" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
    @endif
</div>
@endsection
