<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentoring_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sse_profile_id')->constrained('sse_profiles')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->string('periode_mentoring');
            $table->date('tgl_evaluasi');
            $table->decimal('rata_rata_aspek_1', 5, 2)->default(0);
            $table->decimal('rata_rata_aspek_2', 5, 2)->default(0);
            $table->decimal('rata_rata_aspek_3', 5, 2)->default(0);
            $table->decimal('grand_total', 5, 2)->default(0);
            $table->string('rekomendasi')->nullable();
            $table->enum('approval_rig_supt', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('approval_wsr', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('approval_phr', ['tidak_perlu', 'pending', 'approved', 'rejected'])->default('tidak_perlu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentoring_evaluations');
    }
};