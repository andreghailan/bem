<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->longText('body');
            $table->boolean('is_anonymous')->default(false);
            $table->string('guest_name')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'irrelevant'])->default('pending');
            $table->integer('likes_count')->default(0);
            $table->integer('views_count')->default(0);
            $table->timestamps();
        });

        Schema::create('aspirasi_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->string('tag_name');
            $table->timestamps();
        });

        Schema::create('aspirasi_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_type')->default('image');
            $table->timestamps();
        });

        Schema::create('aspirasi_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('guest_name')->nullable();
            $table->text('body');
            $table->boolean('is_official')->default(false);
            $table->foreignId('parent_id')->nullable()->constrained('aspirasi_replies')->nullOnDelete();
            $table->integer('likes_count')->default(0);
            $table->timestamps();
        });

        Schema::create('aspirasi_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('guest_token')->nullable();
            $table->timestamps();
            $table->unique(['aspirasi_id', 'user_id']);
        });

        Schema::create('aspirasi_reply_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reply_id')->constrained('aspirasi_replies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('guest_token')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('aspirasi_reply_likes');
        Schema::dropIfExists('aspirasi_likes');
        Schema::dropIfExists('aspirasi_replies');
        Schema::dropIfExists('aspirasi_media');
        Schema::dropIfExists('aspirasi_tags');
        Schema::dropIfExists('aspirasi');
    }
};
