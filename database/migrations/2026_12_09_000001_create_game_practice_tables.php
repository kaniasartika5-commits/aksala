<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('games')) {
            Schema::create('games', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_class_id')->nullable()->index();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->string('title');
                $table->string('mode', 30)->default('interactive_quiz'); // interactive_quiz | external_link
                $table->text('description')->nullable();
                $table->string('game_url', 500)->nullable();
                $table->unsignedInteger('points_per_question')->default(10);
                $table->timestamps();
            });
        } else {
            Schema::table('games', function (Blueprint $table) {
                if (!Schema::hasColumn('games', 'school_class_id')) {
                    $table->unsignedBigInteger('school_class_id')->nullable()->index();
                }
                if (!Schema::hasColumn('games', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable()->index();
                }
                if (!Schema::hasColumn('games', 'mode')) {
                    $table->string('mode', 30)->default('interactive_quiz');
                }
                if (!Schema::hasColumn('games', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!Schema::hasColumn('games', 'game_url')) {
                    $table->string('game_url', 500)->nullable();
                }
                if (!Schema::hasColumn('games', 'points_per_question')) {
                    $table->unsignedInteger('points_per_question')->default(10);
                }
            });
        }

        if (!Schema::hasTable('game_questions')) {
            Schema::create('game_questions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('game_id')->index();
                $table->text('question_text')->nullable();
                $table->string('question_image')->nullable();
                $table->string('question_type', 30)->default('multiple_choice'); // multiple_choice | essay
                $table->json('options')->nullable(); // ['A' => ..., 'B' => ..., 'C' => ..., 'D' => ...]
                $table->text('correct_answer')->nullable();
                $table->unsignedInteger('points')->nullable();
                $table->timestamps();

                $table->foreign('game_id')->references('id')->on('games')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('game_attempts')) {
            Schema::create('game_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('game_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('school_class_id')->nullable()->index();
                $table->json('answers')->nullable();
                $table->unsignedInteger('correct_count')->default(0);
                $table->unsignedInteger('total_questions')->default(0);
                $table->unsignedInteger('score')->default(0);
                $table->unsignedInteger('max_score')->default(0);
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();

                $table->foreign('game_id')->references('id')->on('games')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('game_attempts');
        Schema::dropIfExists('game_questions');
        Schema::dropIfExists('games');
    }
};