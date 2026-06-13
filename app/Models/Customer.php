<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = ['name', 'contact', 'tenant_id'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
