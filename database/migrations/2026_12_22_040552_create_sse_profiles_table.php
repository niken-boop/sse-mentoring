<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sse_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jabatan_sse');
            $table->string('kontraktor')->default('PT. Patra Drilling Contractor');
            $table->string('no_kru')->nullable();
            $table->date('start_sse');
            $table->enum('status_sse', ['aktif', 'early_release', 'release', 'perpanjang'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sse_profiles');
    }
};