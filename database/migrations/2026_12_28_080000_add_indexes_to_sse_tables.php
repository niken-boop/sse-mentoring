<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sse_profiles', function (Blueprint $table) {
            $table->index('status_sse');
        });

        Schema::table('f002_evaluations', function (Blueprint $table) {
            $table->index(['submitted_at', 'verified_at']);
        });
    }

    public function down(): void
    {
        Schema::table('f002_evaluations', function (Blueprint $table) {
            $table->dropIndex(['submitted_at', 'verified_at']);
        });

        Schema::table('sse_profiles', function (Blueprint $table) {
            $table->dropIndex(['status_sse']);
        });
    }
};
