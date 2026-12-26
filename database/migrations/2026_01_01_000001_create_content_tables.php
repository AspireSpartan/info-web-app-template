<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'news_items', 'blog_posts', 'projects', 'announcements', 'officials',
        'offers', 'community_photos', 'team_members', 'partner_logos', 'links',
    ];

    public function up(): void
    {
        Schema::create('news_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->date('date')->index();
            $table->string('url', 2048)->nullable();
            $table->string('picture')->nullable();
            $table->boolean('sponsored')->default(false);
            $table->unsignedBigInteger('views')->default(0);
            $this->common($table);
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('image')->nullable();
            $table->string('author');
            $table->string('author_title')->nullable();
            $table->string('author_image')->nullable();
            $table->date('published_at')->index();
            $this->common($table);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('site');
            $table->text('scope');
            $table->text('outcome');
            $table->string('image')->nullable();
            $table->string('url', 2048)->nullable();
            $this->common($table);
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('office');
            $table->date('date')->index();
            $table->text('content');
            $table->boolean('is_new')->default(true);
            $this->common($table);
        });

        Schema::create('officials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('picture')->nullable();
            $table->string('icon')->nullable();
            $this->common($table, ordered: true);
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon');
            $table->string('image')->nullable();
            $this->common($table, ordered: true);
        });

        Schema::create('community_photos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image');
            $this->common($table, ordered: true);
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->text('description');
            $table->string('image')->nullable();
            $table->json('social_links')->nullable();
            $this->common($table, ordered: true);
        });

        Schema::create('partner_logos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $this->common($table, ordered: true);
        });

        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->string('group')->index();
            $table->string('title');
            $table->string('url', 2048);
            $table->string('icon')->nullable();
            $this->common($table, ordered: true);
        });
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function common(Blueprint $table, bool $ordered = false): void
    {
        if ($ordered) {
            $table->unsignedInteger('sort_order')->default(0)->index();
        }

        // Set by "php artisan app:sample-data", so that samples can be removed.
        $table->boolean('is_sample')->default(false);
        $table->timestamps();
    }
};
