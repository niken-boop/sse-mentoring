<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SseProfile extends Model
{
    protected $table = 'sse_profiles';

    protected $fillable = [
        'mentee_id',
        'mentor_id',
        'jabatan_sse',
        'kontraktor',
        'no_kru',
        'start_sse',
        'status_sse',
    ];

    public function mentee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentee_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(F002Evaluation::class, 'sse_profile_id');
    }
}
