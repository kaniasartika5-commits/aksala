<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {$table->timestamp('last_material_viewed_at')->nullable()->after('last_seen_at');
            $table->string('last_viewed_material_title')->nullable()->after('last_material_viewed_at');$table->timestamp('last_submitted_at')->nullable()->after('last_viewed_material_title');
        });

        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->id();$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();$table->date('journal_date');
            $table->unsignedSmallInteger('meeting_number')->nullable();$table->string('material_topic');
            $table->string('file_reference')->nullable();$table->string('progress_status')->nullable();
            $table->text('notes')->nullable();$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_journals');

        Schema::table('users', function (Blueprint $table) {$table->dropColumn([
                'last_material_viewed_at',
                'last_viewed_material_title',
                'last_submitted_at',
            ]);
        });
    }
};