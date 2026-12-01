<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extreme_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'high']);
            $table->enum('platform', ['web', 'mobile'])->nullable();
            $table->tinyInteger('phase')->nullable();
            $table->enum('status', ['not_started', 'in_progress', 'solved', 'rejected'])->default('not_started');
            $table->string('reject_reason')->nullable();
            $table->enum('client_rating', ['yes', 'no'])->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extreme_notes');
    }
};
