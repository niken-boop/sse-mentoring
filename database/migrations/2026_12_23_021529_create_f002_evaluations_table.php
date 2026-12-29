<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('f002_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sse_profile_id')->constrained('sse_profiles')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_evaluasi')->nullable();

            // 1. Checklist Pelatihan Mandatory (disimpan sebagai JSON agar fleksibel)
            $table->json('pelatihan_mandatory')->nullable();

            // 2. Penilaian Kompetensi Umum (Wawancara OE/HES & Pengawas)
            $table->unsignedTinyInteger('skor_komunikasi')->nullable();
            $table->unsignedTinyInteger('skor_k3')->nullable();
            $table->unsignedTinyInteger('skor_teknis')->nullable();
            $table->unsignedTinyInteger('skor_disiplin')->nullable();
            $table->unsignedTinyInteger('skor_total')->nullable();

            // 3. Sertifikat Khusus (opsional)
            $table->string('nama_sertifikat')->nullable();
            $table->date('tgl_berlaku_sertifikat')->nullable();

            // 4. Catatan & Keputusan Akhir
            $table->text('catatan_evaluator')->nullable();
            $table->string('rekomendasi_status')->default('aktif'); // aktif, release, early_release, perpanjang
            $table->string('approval_rig_supt')->nullable();
            $table->string('approval_wsr')->nullable();
            $table->string('approval_phr')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('f002_evaluations');
    }
};