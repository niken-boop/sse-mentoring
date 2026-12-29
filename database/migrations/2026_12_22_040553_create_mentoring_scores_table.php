<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentoring_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentoring_evaluation_id')->constrained('mentoring_evaluations')->cascadeOnDelete();
            $table->foreignId('mentoring_template_id')->constrained('mentoring_templates')->cascadeOnDelete();
            $table->unsignedTinyInteger('skor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentoring_scores');
    }
};