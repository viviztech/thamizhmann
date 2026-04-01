<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slot')->index(); // header_banner, sidebar_top, sidebar_bottom, article_inline, article_after, between_articles, footer_banner
            $table->enum('type', ['image', 'html', 'adsense'])->default('image');
            $table->string('url')->nullable();           // click destination
            $table->string('image_url')->nullable();     // for image type
            $table->text('html_code')->nullable();       // for html/adsense type
            $table->string('alt_text')->nullable();
            $table->enum('size', [
                'leaderboard',   // 728×90
                'billboard',     // 970×90
                'medium_rectangle', // 300×250
                'large_rectangle',  // 336×280
                'half_page',     // 300×600
                'mobile_banner', // 320×50
                'custom',
            ])->default('medium_rectangle');
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0);    // higher = shown first when multiple ads in same slot
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('open_in_new_tab')->default(true);
            $table->unsignedBigInteger('impressions')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
