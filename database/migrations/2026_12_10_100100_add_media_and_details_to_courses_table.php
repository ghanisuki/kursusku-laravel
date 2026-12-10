<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('cover_path')->nullable()->after('status');
            $table->string('icon_path')->nullable()->after('cover_path');
            $table->string('instructor', 100)->nullable()->after('icon_path');
            $table->string('duration', 50)->nullable()->after('instructor');
            $table->string('level', 20)->nullable()->after('duration');
            $table->text('learning_points')->nullable()->after('level');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['cover_path', 'icon_path', 'instructor', 'duration', 'level', 'learning_points']);
        });
    }
};
