<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentoring_templates', function (Blueprint $table) {
            $table->id();
            $table->string('jabatan');
            $table->enum('aspek', ['I_HSE', 'II_ISTILAH_PENTING', 'III_TUGAS_PEKERJAAN']);
            $table->integer('urutan');
            $table->string('nama_item');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentoring_templates');
    }
};