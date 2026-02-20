<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('store_orders')) {
            return;
        }

        Schema::table('store_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('store_orders', 'delivery_url')) {
                $table->string('delivery_url')->nullable()->after('status');
            }
            if (!Schema::hasColumn('store_orders', 'delivery_notes')) {
                $table->text('delivery_notes')->nullable()->after('delivery_url');
            }
            if (!Schema::hasColumn('store_orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('delivery_notes');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('store_orders')) {
            return;
        }

        Schema::table('store_orders', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('store_orders', 'delivery_url')) {
                $drops[] = 'delivery_url';
            }
            if (Schema::hasColumn('store_orders', 'delivery_notes')) {
                $drops[] = 'delivery_notes';
            }
            if (Schema::hasColumn('store_orders', 'delivered_at')) {
                $drops[] = 'delivered_at';
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
