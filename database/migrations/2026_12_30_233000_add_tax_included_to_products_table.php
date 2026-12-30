<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'tax_included')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('tax_included')->default(true)->after('gst_rate');
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('order_items', 'hsn_code')) {
                    $table->string('hsn_code')->nullable()->after('color');
                }
                if (!Schema::hasColumn('order_items', 'gst_rate')) {
                    $table->decimal('gst_rate', 4, 2)->default(5.0)->after('hsn_code');
                }
                if (!Schema::hasColumn('order_items', 'tax_included')) {
                    $table->boolean('tax_included')->default(true)->after('gst_rate');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'tax_included')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('tax_included');
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                foreach (['tax_included', 'gst_rate', 'hsn_code'] as $col) {
                    if (Schema::hasColumn('order_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
