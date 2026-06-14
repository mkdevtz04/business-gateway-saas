@extends('super.layout')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">All Tenants</h1>
        <p class="page-subtitle">{{ $tenants->count() }} registered shops</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

    {{-- Search bar --}}
    <div class="px-5 py-4 border-b border-gray-100">
        <div class="relative max-w-sm">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input id="tenant-search" type="text" placeholder="Search shops…"
                   class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="data-table" id="tenants-table">
            <thead>
                <tr>
                    <th>Shop</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Users</th>
                    <th>Products</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Joined</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $tenant)
                <tr data-search="{{ strtolower($tenant->name . ' ' . $tenant->slug) }}">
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
                    <td class="text-gray-600">{{ $tenant->users_count }}</td>
                    <td class="text-gray-600">{{ $tenant->products_count }}</td>
                    <td class="text-gray-600">{{ number_format($tenant->orders_count) }}</td>
                    <td class="font-semibold text-gray-900">${{ number_format($tenant->orders_sum_total_amount ?? 0, 2) }}</td>
                    <td class="text-gray-400 text-xs">{{ $tenant->created_at->format('d M Y') }}</td>
                    <td class="text-center" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                                class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center mx-auto text-gray-500 hover:text-gray-700 transition-colors">
                            <i class="fas fa-ellipsis-v text-xs"></i>
                        </button>
                        <div x-show="open" x-cloak
                             class="absolute right-4 z-10 bg-white rounded-xl shadow-lg border border-gray-100 py-1 min-w-[160px] text-left">
                            <a href="{{ route('super.tenants.show', $tenant) }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-eye text-xs text-gray-400 w-4"></i> View Details
                            </a>
                            <form method="POST" action="{{ route('super.tenants.toggle-status', $tenant) }}"
                                  data-confirm="{{ $tenant->status === 'suspended' ? 'Activate' : 'Suspend' }} \"{{ $tenant->name }}\"?"
                                  data-label="{{ $tenant->status === 'suspended' ? 'Activate' : 'Suspend' }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm {{ $tenant->status === 'suspended' ? 'text-emerald-700 hover:bg-emerald-50' : 'text-amber-700 hover:bg-amber-50' }} transition-colors">
                                    <i class="fas {{ $tenant->status === 'suspended' ? 'fa-check-circle' : 'fa-ban' }} text-xs w-4"></i>
                                    {{ $tenant->status === 'suspended' ? 'Activate' : 'Suspend' }}
                                </button>
                            </form>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('super.tenants.destroy', $tenant) }}"
                                  data-confirm="Permanently delete \"{{ $tenant->name }}\" and ALL its data? This cannot be undone."
                                  data-label="Delete">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-trash text-xs w-4"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-14 text-gray-400">
                        <i class="fas fa-store text-3xl text-gray-200 block mb-3"></i>
                        No tenants registered yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('tenant-search').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tenants-table tbody tr[data-search]').forEach(row => {
        row.style.display = !q || row.dataset.search.includes(q) ? '' : 'none';
    });
});
</script>
@endpush
@endsection
