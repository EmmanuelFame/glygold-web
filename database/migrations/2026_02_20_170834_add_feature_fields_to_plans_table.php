<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'highlights')) {
                $table->json('highlights')->nullable()->after('features_json');
            }
            if (!Schema::hasColumn('plans', 'delivery_days')) {
                $table->unsignedSmallInteger('delivery_days')->nullable()->after('highlights');
            }
            if (!Schema::hasColumn('plans', 'features_included')) {
                $table->json('features_included')->nullable()->after('delivery_days');
            }
            if (!Schema::hasColumn('plans', 'features_not_included')) {
                $table->json('features_not_included')->nullable()->after('features_included');
            }
            if (!Schema::hasColumn('plans', 'theme_slots')) {
                $table->unsignedTinyInteger('theme_slots')->default(1)->after('features_not_included');
            }
            if (!Schema::hasColumn('plans', 'support_note')) {
                $table->string('support_note')->nullable()->after('theme_slots');
            }
        });
    }

    public function down(): void {
        Schema::table('plans', function (Blueprint $table) {
            foreach (['support_note', 'theme_slots', 'features_not_included', 'features_included', 'delivery_days', 'highlights'] as $col) {
                if (Schema::hasColumn('plans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
