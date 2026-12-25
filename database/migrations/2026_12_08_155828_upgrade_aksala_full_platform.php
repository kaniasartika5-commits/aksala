<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Matematika 8A
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_class_id')->nullable()->after('role')->constrained('school_classes')->nullOnDelete();
            $table->unsignedInteger('login_count')->default(0)->after('password');
            $table->timestamp('last_seen_at')->nullable()->after('login_count');
        });

        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->unsignedInteger('meeting_number'); // Pertemuan 1..16
            $table->date('session_date');
            $table->string('topic')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained('attendance_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa'])->default('hadir');
            $table->timestamps();
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->foreignId('school_class_id')->nullable()->after('id')->constrained('school_classes')->nullOnDelete();
        });

        Schema::table('meetings', function (Blueprint $table) {
            $table->unsignedInteger('meeting_number')->default(1)->after('chapter_id');
            $table->date('due_date')->nullable()->after('title');
            $table->string('video_link')->nullable()->after('material_file');
        });

        // Subbab & Bacaan di Learning Center
        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
            $table->string('subchapter_title');
            $table->text('content')->nullable();
            $table->string('attachment_file')->nullable(); // foto/video/pdf
            $table->string('media_link')->nullable(); // link video/referensi
            $table->timestamps();
        });

        // Komentar privat per materi (hanya murid pengirim & guru yang bisa melihat)
        Schema::create('material_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->constrained('learning_materials')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->text('teacher_reply')->nullable();
            $table->timestamps();
        });

        // Student Voice: Forum kelas (public) & Diskusi privat dengan guru (private)
        Schema::create('student_voices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('visibility', ['class', 'private'])->default('class');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->text('teacher_reply')->nullable();
            $table->timestamps();
        });

        // Daftar Games Interaktif (Guru input link, Murid bermain)
        Schema::create('learning_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->string('title');
            $table->string('game_url');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_games');
        Schema::dropIfExists('student_voices');
        Schema::dropIfExists('material_comments');
        Schema::dropIfExists('learning_materials');
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropColumn(['meeting_number', 'due_date', 'video_link']);
        });
        Schema::table('chapters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_class_id');
        });
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_sessions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_class_id');
            $table->dropColumn(['login_count', 'last_seen_at']);
        });
        Schema::dropIfExists('school_classes');
    }
};