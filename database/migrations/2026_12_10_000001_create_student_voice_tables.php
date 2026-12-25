<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('forum_sessions')) {
            Schema::create('forum_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('vc_link')->nullable();
                $table->dateTime('starts_at');
                $table->dateTime('ends_at');
                $table->boolean('is_open')->default(true);
                $table->timestamp('closed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('forum_messages')) {
            Schema::create('forum_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('forum_session_id')->constrained('forum_sessions')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->text('body')->nullable();
                $table->string('media_link')->nullable();
                $table->string('attachment_file')->nullable();
                $table->string('voice_file')->nullable();
                $table->timestamp('edited_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('private_voices')) {
            Schema::create('private_voices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->text('body')->nullable();
                $table->string('media_link')->nullable();
                $table->string('attachment_file')->nullable();
                $table->string('voice_file')->nullable();
                $table->text('teacher_reply')->nullable();
                $table->string('reply_attachment_file')->nullable();
                $table->string('reply_voice_file')->nullable();
                $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('replied_at')->nullable();
                $table->timestamp('edited_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_messages');
        Schema::dropIfExists('forum_sessions');
        Schema::dropIfExists('private_voices');
    }
};