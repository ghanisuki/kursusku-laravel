<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Tanpa foreign key: log tetap ada walaupun akun staff dihapus.
            // Nama dan role disalin (snapshot) saat aktivitas terjadi.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name', 120);
            $table->string('user_role', 20)->nullable();
            $table->string('action', 20)->index();   // create | update | delete
            $table->string('module', 30)->index();   // Course | Participant | Enrollment | Staff
            $table->unsignedBigInteger('record_id')->nullable();
            $table->string('description', 500);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
