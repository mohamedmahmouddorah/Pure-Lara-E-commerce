@extends('layouts.app')

@section('title', 'Admin Dashboard - PureSoft')

@section('content')
<div class="py-5">
    <div class="mb-5 animate-fadeIn">
        <h2 class="mb-2"><i class="bi bi-shield-lock me-2 text-primary"></i> Administrator Dashboard</h2>
        <p class="text-white-50">Global platform overview and user management.</p>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5 animate-fadeInUp">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-people"></i></div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon cyan"><i class="bi bi-box-seam"></i></div>
                <div class="stat-value">{{ $totalProducts }}</div>
                <div class="stat-label">Total Products</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-cart-check"></i></div>
                <div class="stat-value">{{ $totalOrders }}</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value">{{ number_format($totalRevenue, 0) }}</div>
                <div class="stat-label">Total Revenue (EGP)</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8 animate-fadeInUp" style="animation-delay: 0.1s;">
            <div class="glass-card p-0 overflow-hidden">
                <div class="p-4 border-bottom border-white border-opacity-10 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Orders</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary">Last 10</span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $ro)
                                <tr>
                                    <td class="ps-4 text-accent fw-bold">#{{ $ro->id }}</td>
                                    <td>{{ e($ro->buyer->username ?? '') }}</td>
                                    <td>{{ number_format($ro->total, 2) }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $ro->status }}">
                                            {{ ucfirst($ro->status) }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-white-50 small">{{ $ro->created_at->format('M d, H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- User Management -->
        <div class="col-lg-4 animate-fadeInUp" style="animation-delay: 0.2s;">
            <div class="glass-card p-0 overflow-hidden">
                <div class="p-4 border-bottom border-white border-opacity-10">
                    <h5 class="mb-0">User Directory</h5>
                </div>
                <div class="p-3" style="max-height: 500px; overflow-y: auto;">
                    @foreach ($users as $u)
                        <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2 {{ $u->is_active ? 'bg-secondary bg-opacity-10' : 'bg-danger bg-opacity-10' }} border border-white border-opacity-10">
                            <div class="min-width-0">
                                <div class="fw-bold text-truncate">{{ e($u->username) }}</div>
                                <div class="small text-white-50 text-truncate">{{ $u->email }}</div>
                                <span class="badge rounded-pill bg-dark text-white-50 mt-1">{{ strtoupper($u->role) }}</span>
                            </div>
                            <div class="ms-3">
                                <a href="{{ route('admin.toggle-user', $u->id) }}" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-success' }}" title="{{ $u->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="bi {{ $u->is_active ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
