<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas de contenido del sitio. Los campos `json` traducibles guardan
 * {"es": "...", "pt": "..."} (español de Argentina / portugués de Brasil).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();           // comerciales, gran-escala, photo-points, decorativos
            $table->json('title');
            $table->json('card_text')->nullable();     // texto corto de la tarjeta en Inicio
            $table->json('description')->nullable();   // texto largo en Murales para marcas
            $table->json('ideal_for')->nullable();
            $table->json('size')->nullable();
            $table->json('duration')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_highlighted')->default(true); // decorativos va con menos peso visual
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('subtitle')->nullable();       // bajada
            $table->string('client')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('Argentina');
            $table->unsignedSmallInteger('year')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('segment')->nullable();      // grande, pyme, particular
            $table->unsignedInteger('surface_m2')->nullable();
            $table->json('duration')->nullable();
            $table->json('materials')->nullable();
            $table->json('challenge')->nullable();
            $table->json('idea')->nullable();
            $table->json('process')->nullable();
            $table->json('result')->nullable();
            $table->json('quote')->nullable();
            $table->string('quote_author')->nullable();
            $table->string('quote_role')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('process_images')->nullable(); // [{image, caption:{es,pt}}]
            $table->string('video_url')->nullable();
            $table->string('video_orientation')->default('horizontal');
            $table->json('credits')->nullable();        // [{name, handle}]
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->boolean('client_permission')->default(false);
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('image');   // image | video
            $table->string('image')->nullable();
            $table->string('video_url')->nullable();
            $table->string('orientation')->default('horizontal'); // horizontal | vertical
            $table->json('title')->nullable();
            $table->json('caption')->nullable();
            $table->foreignId('work_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('slug');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('focus_keyword')->nullable();
            $table->json('keywords')->nullable();
            $table->json('hashtags')->nullable();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('status')->default('draft');  // draft | published
            $table->timestamp('published_at')->nullable();
            $table->boolean('ai_assisted')->default(false);
            $table->foreignId('work_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        Schema::create('press_items', function (Blueprint $table) {
            $table->id();
            $table->string('outlet');
            $table->json('title');
            $table->string('url', 500)->nullable();
            $table->date('published_on')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('url')->nullable();
            $table->string('kind')->default('brand');    // institution | brand | social
            $table->boolean('in_trust_strip')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->json('quote');
            $table->string('author');
            $table->string('role')->nullable();
            $table->string('company')->nullable();
            $table->string('photo')->nullable();
            $table->string('video_url')->nullable();
            $table->string('video_orientation')->default('vertical');
            $table->foreignId('work_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('has_permission')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->json('question');
            $table->json('answer');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('whatsapp')->nullable();
            $table->string('city')->nullable();
            $table->string('space_type')->nullable();
            $table->string('measurements')->nullable();
            $table->string('photos_link', 500)->nullable();
            $table->text('goal')->nullable();
            $table->string('budget_range')->nullable();
            $table->string('deadline')->nullable();
            $table->string('source')->nullable();
            $table->boolean('consent')->default(false);
            $table->string('locale', 5)->default('es');
            $table->string('status')->default('new');
            $table->text('notes')->nullable();
            $table->json('utm')->nullable();
            $table->string('landing_page', 500)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title')->default('Nueva conversación');
            $table->timestamps();
        });

        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_conversation_id')->constrained()->cascadeOnDelete();
            $table->string('role');                      // user | assistant
            $table->longText('content');
            $table->unsignedInteger('tokens')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['ai_messages', 'ai_conversations', 'leads', 'faqs', 'testimonials', 'clients', 'press_items', 'articles', 'gallery_items', 'works', 'services', 'settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
