<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->unsignedSmallInteger('duration_minutes');
            $table->enum('session_type', ['focus', 'short_break', 'long_break'])->default('focus');
            $table->boolean('completed')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'started_at']);
            $table->index(['user_id', 'completed', 'session_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
