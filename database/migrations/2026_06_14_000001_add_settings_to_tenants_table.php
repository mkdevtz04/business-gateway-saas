<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('currency_symbol', 10)->default('Tsh')->after('status');
            $table->string('logo_path')->nullable()->after('currency_symbol');
            $table->string('receipt_header')->nullable()->after('logo_path');
            $table->string('receipt_footer')->nullable()->after('receipt_header');
        });
    }
    public function down(): void {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['currency_symbol', 'logo_path', 'receipt_header', 'receipt_footer']);
        });
    }
};
