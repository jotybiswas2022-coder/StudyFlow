<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudySession extends Model
{
    use HasFactory;

    public const TYPES = ['focus', 'short_break', 'long_break'];

    protected $fillable = [
        'user_id',
        'subject_id',
        'started_at',
        'ended_at',
        'duration_minutes',
        'session_type',
        'completed',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration_minutes' => 'integer',
            'completed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Only completed focus sessions count as real study time.
     */
    public function scopeCounted(Builder $query): Builder
    {
        return $query->where('completed', true)->where('session_type', 'focus');
    }
}
