<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sse_profiles', function (Blueprint $table) {
            $table->unique('mentee_id');
        });

        Schema::table('f002_evaluations', function (Blueprint $table) {
            $table->unique('sse_profile_id');
            $table->foreignId('verified_by')
                ->nullable()
                ->after('approval_phr')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('f002_evaluations', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['verified_by', 'verified_at']);
            $table->dropUnique(['sse_profile_id']);
        });

        Schema::table('sse_profiles', function (Blueprint $table) {
            $table->dropUnique(['mentee_id']);
        });
    }
};
