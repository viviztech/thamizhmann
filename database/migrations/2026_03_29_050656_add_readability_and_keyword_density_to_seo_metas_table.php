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
        Schema::table('seo_metas', function (Blueprint $table) {
            $table->decimal('readability_score', 5, 2)->nullable()->after('focus_keyword');
            $table->json('keyword_density')->nullable()->after('readability_score');
            $table->json('ai_suggestions')->nullable()->after('keyword_density');
            $table->boolean('ai_generated')->default(false)->after('ai_suggestions');
        });
    }

    public function down(): void
    {
        Schema::table('seo_metas', function (Blueprint $table) {
            $table->dropColumn(['readability_score', 'keyword_density', 'ai_suggestions', 'ai_generated']);
        });
    }
};
