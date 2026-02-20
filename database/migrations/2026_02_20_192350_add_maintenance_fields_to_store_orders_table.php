<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('store_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('store_orders', 'maintenance_months_prepay')) {
                $table->unsignedTinyInteger('maintenance_months_prepay')->default(1)->after('setup_fee_currency');
            }
            if (!Schema::hasColumn('store_orders', 'maintenance_discount_percent')) {
                $table->unsignedTinyInteger('maintenance_discount_percent')->default(0)->after('maintenance_months_prepay');
            }
            if (!Schema::hasColumn('store_orders', 'maintenance_monthly_amount')) {
                $table->bigInteger('maintenance_monthly_amount')->default(0)->after('maintenance_discount_percent');
            }
            if (!Schema::hasColumn('store_orders', 'maintenance_currency')) {
                $table->string('maintenance_currency', 3)->default('USD')->after('maintenance_monthly_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('store_orders', function (Blueprint $table) {
            foreach (['maintenance_currency','maintenance_monthly_amount','maintenance_discount_percent','maintenance_months_prepay'] as $col) {
                if (Schema::hasColumn('store_orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
