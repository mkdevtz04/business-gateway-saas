<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::withCount(['users', 'products', 'orders'])
            ->withSum('orders', 'total_amount')
            ->latest()
            ->get();

        return view('super.tenants.index', compact('tenants'));
    }

    public function show(Tenant $tenant)
    {
        $stats = [
            'users_count'    => $tenant->users()->count(),
            'products_count' => $tenant->products()->count(),
            'orders_count'   => $tenant->orders()->count(),
            'revenue'        => $tenant->orders()->sum('total_amount'),
        ];

        $users = $tenant->users()->orderBy('role')->get();

        $recentOrders = Order::where('tenant_id', $tenant->id)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('super.tenants.show', compact('tenant', 'stats', 'users', 'recentOrders'));
    }

    public function toggleStatus(Tenant $tenant)
    {
        $newStatus = $tenant->status === 'suspended' ? 'active' : 'suspended';
        $tenant->update(['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'activated' : 'suspended';
        return back()->with('success', "\"{$tenant->name}\" has been {$label}.");
    }

    public function destroy(Tenant $tenant)
    {
        $name = $tenant->name;
        $tenant->delete();

        return redirect()->route('super.tenants.index')
            ->with('success', "\"{$name}\" and all its data have been deleted.");
    }

    public function impersonate(Tenant $tenant)
    {
        $firstAdmin = User::withoutGlobalScopes()
            ->where('tenant_id', $tenant->id)
            ->whereIn('role', ['admin', 'owner'])
            ->first();

        if (!$firstAdmin) {
            return back()->with('error', 'No admin/owner user found in this tenant.');
        }

        session()->put('impersonating_super_admin', auth()->id());
        session()->put('impersonating_tenant', $tenant->id);

        Auth::login($firstAdmin);

        return redirect("/{$tenant->slug}/dashboard")
            ->with('success', "Now viewing as {$tenant->name}. Use the banner to stop impersonating.");
    }
}
