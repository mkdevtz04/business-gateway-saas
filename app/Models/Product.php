<?php

namespace App\Models;

use App\Notifications\LowStockNotification;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'name',
        'sku',
        'category_id',
        'quantity_available',
        'low_stock_threshold',
        'is_active',
        'size',
        'price',
        'cost_price',
        'tax_rate',
        'last_updated',
        'image_path',
        'tenant_id',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'cost_price'  => 'decimal:2',
        'price'       => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function checkLowStock()
    {
        if ($this->quantity_available < $this->low_stock_threshold) {
            Auth::user()->notify(new LowStockNotification($this));
        }
    }
}
