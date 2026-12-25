<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('games')) {
            Schema::table('games', function (Blueprint $table) {
                if (!Schema::hasColumn('games', 'is_finished')) {
                    $table->boolean('is_finished')->default(false)->after('points_per_question');
                }
                if (!Schema::hasColumn('games', 'has_timer')) {
                    $table->boolean('has_timer')->default(false)->after('is_finished');
                }
                if (!Schema::hasColumn('games', 'duration_minutes')) {
                    $table->unsignedInteger('duration_minutes')->nullable()->after('has_timer');
                }
            });
        }

        if (Schema::hasTable('game_attempts')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                if (!Schema::hasColumn('game_attempts', 'exit_count')) {
                    $table->unsignedInteger('exit_count')->default(0)->after('score');
                }
                if (!Schema::hasColumn('game_attempts', 'anti_cheat_log')) {
                    $table->text('anti_cheat_log')->nullable()->after('exit_count');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('games')) {
            Schema::table('games', function (Blueprint $table) {
                foreach (['is_finished', 'has_timer', 'duration_minutes'] as $col) {
                    if (Schema::hasColumn('games', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('game_attempts')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                foreach (['exit_count', 'anti_cheat_log'] as $col) {
                    if (Schema::hasColumn('game_attempts', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};