<?php

namespace App\Services;

use App\Models\Tenant;

class PlanLimitService
{
    const LIMITS = [
        'free' => [
            'clerks'         => 1,
            'products'       => 50,
            'monthly_orders' => 100,
        ],
        'pro' => [
            'clerks'         => PHP_INT_MAX,
            'products'       => PHP_INT_MAX,
            'monthly_orders' => PHP_INT_MAX,
        ],
    ];

    public function __construct(private TenantManager $manager) {}

    private function tenant(): Tenant
    {
        return $this->manager->get();
    }

    private function limit(string $key): int
    {
        $plan = $this->tenant()->plan ?? 'free';
        return self::LIMITS[$plan][$key] ?? PHP_INT_MAX;
    }

    public function clerksReached(): bool
    {
        return $this->tenant()->users()->where('role', 'clerk')->count() >= $this->limit('clerks');
    }

    public function productsReached(): bool
    {
        return $this->tenant()->products()->count() >= $this->limit('products');
    }

    public function monthlyOrdersReached(): bool
    {
        return $this->tenant()->orders()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count() >= $this->limit('monthly_orders');
    }

    public function clerkLimit(): int   { return $this->limit('clerks'); }
    public function productLimit(): int { return $this->limit('products'); }
    public function orderLimit(): int   { return $this->limit('monthly_orders'); }

    public function planName(): string  { return ucfirst($this->tenant()->plan ?? 'free'); }
}
