<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('banners') && !Schema::hasColumn('banners', 'mobile_image')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->string('mobile_image')->nullable()->after('image');
            });
        }

        if (Schema::hasTable('section_banners') && !Schema::hasColumn('section_banners', 'mobile_image')) {
            Schema::table('section_banners', function (Blueprint $table) {
                $table->string('mobile_image')->nullable()->after('image');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'mobile_image')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('mobile_image');
            });
        }

        if (Schema::hasTable('section_banners') && Schema::hasColumn('section_banners', 'mobile_image')) {
            Schema::table('section_banners', function (Blueprint $table) {
                $table->dropColumn('mobile_image');
            });
        }
    }
};
