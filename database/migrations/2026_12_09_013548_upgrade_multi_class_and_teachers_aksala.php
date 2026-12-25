<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_classes', function (Blueprint $table) {
            $table->foreignId('teacher_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });

        Schema::create('class_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['school_class_id', 'user_id']);
        });

        // Pindahkan relasi school_class_id lama ke tabel pivot class_user
        $existingLinks = DB::table('users')
            ->whereNotNull('school_class_id')
            ->select('id', 'school_class_id')
            ->get();

        foreach ($existingLinks as $link) {
            DB::table('class_user')->insertOrIgnore([
                'school_class_id' => $link->school_class_id,
                'user_id' => $link->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('class_user');
        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('teacher_id');
        });
    }
};