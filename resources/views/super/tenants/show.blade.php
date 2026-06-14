@extends('super.layout')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('super.tenants.index') }}" class="text-sm text-gray-400 hover:text-gray-600 flex items-center gap-1 mb-1">
            <i class="fas fa-arrow-left text-xs"></i> All Tenants
        </a>
        <h1 class="page-title">{{ $tenant->name }}</h1>
        <p class="page-subtitle">/{{ $tenant->slug }} &mdash; joined {{ $tenant->created_at->format('d M Y') }}</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('super.tenants.impersonate', $tenant) }}">
            @csrf
            <button type="submit" class="btn btn-sm bg-indigo-600 hover:bg-indigo-700 text-white">
                <i class="fas fa-user-secret text-xs"></i> Impersonate
            </button>
        </form>
        <form method="POST" action="{{ route('super.tenants.toggle-status', $tenant) }}"
              data-confirm="{{ $tenant->status === 'suspended' ? 'Activate' : 'Suspend' }} \"{{ $tenant->name }}\"?"
              data-label="{{ $tenant->status === 'suspended' ? 'Activate' : 'Suspend' }}">
            @csrf @method('PATCH')
            <button type="submit"
                    class="btn {{ $tenant->status === 'suspended' ? 'btn-success' : 'btn-danger' }} btn-sm">
                <i class="fas {{ $tenant->status === 'suspended' ? 'fa-check-circle' : 'fa-ban' }} text-xs"></i>
                {{ $tenant->status === 'suspended' ? 'Activate Shop' : 'Suspend Shop' }}
            </button>
        </form>
        <form method="POST" action="{{ route('super.tenants.destroy', $tenant) }}"
              data-confirm="Permanently delete \"{{ $tenant->name }}\" and ALL its data? This cannot be undone."
              data-label="Delete">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash text-xs"></i> Delete
            </button>
        </form>
    </div>
</div>

{{-- Status + plan badges --}}
<div class="flex items-center gap-3 mb-6">
    @if($tenant->status === 'active')
        <span class="badge badge-green"><i class="fas fa-circle text-xs mr-1"></i> Active</span>
    @elseif($tenant->status === 'trial')
        <span class="badge badge-amber"><i class="fas fa-clock text-xs mr-1"></i> Trial</span>
    @else
        <span class="badge badge-red"><i class="fas fa-ban text-xs mr-1"></i> Suspended</span>
    @endif
    <span class="badge {{ $tenant->plan === 'pro' ? 'badge-blue' : 'badge-gray' }}">
        {{ strtoupper($tenant->plan) }} Plan
    </span>
    @if($tenant->trial_ends_at)
        <span class="text-xs text-gray-400">Trial ends {{ $tenant->trial_ends_at->format('d M Y') }}</span>
    @endif
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <p class="stat-label">Users</p>
        <p class="stat-value">{{ $stats['users_count'] }}</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Products</p>
        <p class="stat-value">{{ $stats['products_count'] }}</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Orders</p>
        <p class="stat-value">{{ number_format($stats['orders_count']) }}</p>
    </div>
    <div class="stat-card">
        <p class="stat-label">Total Revenue</p>
        <p class="stat-value">${{ number_format($stats['revenue'], 2) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Users --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Users</h2>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="text-gray-500 text-xs">{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-gray capitalize">{{ $user->role }}</span>
                    </td>
                    <td class="text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-8 text-gray-400">No users yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-900">Recent Orders</h2>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Clerk</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="font-mono text-xs text-gray-500">#{{ $order->id }}</td>
                    <td class="text-gray-700">{{ $order->user?->name ?? '—' }}</td>
                    <td class="font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                    <td class="text-gray-400 text-xs">{{ $order->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-8 text-gray-400">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
