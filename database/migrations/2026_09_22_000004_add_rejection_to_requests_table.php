<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->enum('status', ['not_started', 'in_progress', 'solved', 'rejected'])->change();
            $table->string('reject_reason')->nullable()->after('status');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('type', ['in_progress', 'solved', 'reply', 'rejected'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('type', ['in_progress', 'solved', 'reply'])->change();
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn('reject_reason');
            $table->enum('status', ['not_started', 'in_progress', 'solved'])->change();
        });
    }
};