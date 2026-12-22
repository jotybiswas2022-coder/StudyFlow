<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'title',
        'exam_date',
        'exam_time',
        'location',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'exam_date' => 'date:Y-m-d',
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
     * Full start datetime of the exam.
     */
    public function startsAt(): Carbon
    {
        $date = $this->exam_date instanceof Carbon ? $this->exam_date->copy() : Carbon::parse($this->exam_date);
        if ($this->exam_time) {
            $parts = explode(':', $this->exam_time);
            $date->setTime((int) $parts[0], (int) ($parts[1] ?? 0));
        } else {
            $date->setTime(0, 0);
        }

        return $date;
    }

    public function isUpcoming(): bool
    {
        $endOfExamDay = $this->startsAt()->endOfDay();

        return $endOfExamDay->gte(Carbon::now());
    }

    public function daysRemaining(): int
    {
        $today = Carbon::today();
        $examDay = Carbon::parse($this->exam_date)->startOfDay();

        return (int) $today->diffInDays($examDay, false);
    }
}
