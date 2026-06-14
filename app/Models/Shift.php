<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'user_id', 'opening_float',
        'closing_cash', 'notes', 'opened_at', 'closed_at',
    ];

    protected $casts = [
        'opening_float' => 'decimal:2',
        'closing_cash'  => 'decimal:2',
        'opened_at'     => 'datetime',
        'closed_at'     => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }

    public function cashSales(): float
    {
        return (float) $this->orders()->where('payment_method', 'cash')->sum('total_amount');
    }

    public function expectedCash(): float
    {
        return (float) $this->opening_float + $this->cashSales();
    }

    public function discrepancy(): ?float
    {
        if ($this->closing_cash === null) return null;
        return (float) $this->closing_cash - $this->expectedCash();
    }
}
