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
        Schema::create('fb_auto_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('post_replies', ['all', 'specific'])->default('all');
            $table->enum('comment_replies', ['all', 'specific'])->default('all');
            $table->boolean('like_comment')->default(false);
            $table->boolean('enable_replies')->default(false);
            $table->boolean('delay_between_replies')->default(false);
            $table->string('delay_between_replies_value')->nullable();
            $table->string('delay_between_replies_selected')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('fb_auto_reply_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fb_auto_reply_id')->constrained('fb_auto_replies')->onDelete('cascade');
            $table->string('post_id');
            $table->timestamps();
        });

        Schema::create('fb_auto_reply_keywords', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fb_auto_reply_id')->constrained('fb_auto_replies')->onDelete('cascade');
            $table->string('keyword');
            $table->timestamps();
        });

        Schema::create('fb_auto_reply_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fb_auto_reply_id')->constrained('fb_auto_replies')->onDelete('cascade');
            $table->text('reply_text');
            $table->timestamps();
        });

        Schema::create('fb_auto_reply_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fb_auto_reply_id')->constrained('fb_auto_replies')->onDelete('cascade');
            $table->string('key');
            $table->string('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fb_auto_reply_settings');
        Schema::dropIfExists('fb_auto_reply_replies');
        Schema::dropIfExists('fb_auto_reply_keywords');
        Schema::dropIfExists('fb_auto_reply_posts');
        Schema::dropIfExists('fb_auto_replies');
    }
};
