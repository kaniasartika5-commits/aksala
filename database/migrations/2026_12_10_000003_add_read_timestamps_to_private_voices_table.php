<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('private_voices', function (Blueprint $table) {
            if (!Schema::hasColumn('private_voices', 'read_by_teacher_at')) {
                $table->timestamp('read_by_teacher_at')->nullable();
            }
            if (!Schema::hasColumn('private_voices', 'reply_read_by_student_at')) {
                $table->timestamp('reply_read_by_student_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('private_voices', function (Blueprint $table) {
            if (Schema::hasColumn('private_voices', 'read_by_teacher_at')) {
                $table->dropColumn('read_by_teacher_at');
            }
            if (Schema::hasColumn('private_voices', 'reply_read_by_student_at')) {
                $table->dropColumn('reply_read_by_student_at');
            }
        });
    }
};