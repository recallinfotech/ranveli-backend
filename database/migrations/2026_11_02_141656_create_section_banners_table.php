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
        Schema::create('section_banners', function (Blueprint $table) {
            $table->id();
            $table->string('section_key'); // 'new_arrivals', 'featured_pieces', 'occasion', 'bestsellers'
            $table->integer('slot_number')->default(1);
            $table->string('title')->nullable();
            $table->text('image')->nullable();
            $table->string('link')->nullable()->default('/shop');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['section_key', 'slot_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_banners');
    }
};
