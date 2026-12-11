<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Texto alternativo propio (ES/PT) para fotos y título accesible para videos.
 * Las fotos de proceso de cada obra lo guardan dentro de process_images (JSON), sin columna nueva.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('works', function (Blueprint $table) {
            $table->json('cover_alt')->nullable()->after('cover_image');
            $table->json('video_title')->nullable()->after('video_url');
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->json('alt')->nullable()->after('caption');
        });
    }

    public function down(): void
    {
        Schema::table('works', fn (Blueprint $table) => $table->dropColumn(['cover_alt', 'video_title']));
        Schema::table('gallery_items', fn (Blueprint $table) => $table->dropColumn('alt'));
    }
};
