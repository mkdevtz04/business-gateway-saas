<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 100)->nullable()->after('name');
            $table->decimal('cost_price', 8, 2)->nullable()->after('price');
            $table->integer('low_stock_threshold')->default(10)->after('quantity_available');
            $table->boolean('is_active')->default(true)->after('low_stock_threshold');
            $table->unique(['tenant_id', 'sku'], 'products_tenant_sku_unique');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_tenant_sku_unique');
            $table->dropColumn(['sku', 'cost_price', 'low_stock_threshold', 'is_active']);
        });
    }
};
