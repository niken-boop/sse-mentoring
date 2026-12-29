<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class F002Evaluation extends Model
{
    protected $table = 'f002_evaluations';

    protected $fillable = [
        'sse_profile_id',
        'evaluator_id',
        'tanggal_evaluasi',
        'pelatihan_mandatory',
        'skor_komunikasi',
        'skor_k3',
        'skor_teknis',
        'skor_disiplin',
        'skor_total',
        'nama_sertifikat',
        'tgl_berlaku_sertifikat',
        'catatan_evaluator',
        'rekomendasi_status',
        'submitted_at',
        'approval_rig_supt',
        'approval_wsr',
        'approval_phr',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'pelatihan_mandatory' => 'array',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function sseProfile(): BelongsTo
    {
        return $this->belongsTo(SseProfile::class, 'sse_profile_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
