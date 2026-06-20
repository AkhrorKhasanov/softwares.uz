<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('developer')->nullable();
            $table->text('short_description');
            $table->longText('description');
            $table->string('icon')->nullable();
            $table->json('screenshots')->nullable();
            $table->string('website_url')->nullable();
            $table->string('platform')->default('windows');
            $table->string('license')->default('free');
            $table->string('version')->nullable();
            $table->bigInteger('download_count')->default(0);
            $table->bigInteger('view_count')->default(0);
            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('rating_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->json('tags')->nullable();
            $table->json('requirements')->nullable();
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_featured', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
