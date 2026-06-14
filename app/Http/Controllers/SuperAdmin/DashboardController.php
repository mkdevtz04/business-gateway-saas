<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tenants'     => Tenant::count(),
            'active_tenants'    => Tenant::where('status', 'active')->count(),
            'trial_tenants'     => Tenant::where('status', 'trial')->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
            'total_orders'      => Order::count(),
            'total_revenue'     => Order::sum('total_amount'),
            'total_users'       => User::where('is_super_admin', false)->count(),
        ];

        $recentTenants = Tenant::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->latest()
            ->take(8)
            ->get();

        return view('super.dashboard', compact('stats', 'recentTenants'));
    }
}
