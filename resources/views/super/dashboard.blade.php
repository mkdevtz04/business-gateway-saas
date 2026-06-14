@extends('super.layout')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Platform Overview</h1>
        <p class="page-subtitle">All tenants and platform-wide stats</p>
    </div>
</div>

{{-- Stats grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <p class="stat-label">Total Shops</p>
        <p class="stat-value">{{ $stats['total_tenants'] }}</p>
        <p class="text-xs text-gray-400 mt-1">registered tenants</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Active</p>
        <p class="stat-value text-emerald-600">{{ $stats['active_tenants'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['trial_tenants'] }} on trial</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Total Revenue</p>
        <p class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</p>
        <p class="text-xs text-gray-400 mt-1">across all shops</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Total Orders</p>
        <p class="stat-value">{{ number_format($stats['total_orders']) }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['total_users'] }} users total</p>
    </div>
</div>

{{-- Status breakdown --}}
@if($stats['suspended_tenants'] > 0)
<div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm font-medium px-4 py-3 rounded-xl mb-6">
    <i class="fas fa-ban text-red-500"></i>
    {{ $stats['suspended_tenants'] }} tenant(s) currently suspended.
    <a href="{{ route('super.tenants.index') }}" class="underline ml-1">View all</a>
</div>
@endif

{{-- Recent tenants table --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-sm font-semibold text-gray-900">Recent Tenants</h2>
        <a href="{{ route('super.tenants.index') }}" class="text-xs text-blue-600 hover:underline font-medium">
            View all <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Shop</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTenants as $tenant)
                <tr>
                    <td>
                        <a href="{{ route('super.tenants.show', $tenant) }}" class="font-semibold text-gray-900 hover:text-blue-600">
                            {{ $tenant->name }}
                        </a>
                        <p class="text-xs text-gray-400">/{{ $tenant->slug }}</p>
                    </td>
                    <td>
                        <span class="badge {{ $tenant->plan === 'pro' ? 'badge-blue' : 'badge-gray' }}">
                            {{ strtoupper($tenant->plan) }}
                        </span>
                    </td>
                    <td>
                        @if($tenant->status === 'active')
                            <span class="badge badge-green">Active</span>
                        @elseif($tenant->status === 'trial')
                            <span class="badge badge-amber">Trial</span>
                        @else
                            <span class="badge badge-red">Suspended</span>
                        @endif
                    </td>
                    <td class="text-gray-600">{{ number_format($tenant->orders_count) }}</td>
                    <td class="font-semibold text-gray-900">${{ number_format($tenant->orders_sum_total_amount ?? 0, 2) }}</td>
                    <td class="text-gray-400">{{ $tenant->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-gray-400">No tenants yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
