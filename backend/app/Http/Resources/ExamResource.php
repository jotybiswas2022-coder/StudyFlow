<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Exam */
class ExamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'exam_date' => $this->exam_date?->format('Y-m-d'),
            'exam_time' => $this->exam_time ? substr((string) $this->exam_time, 0, 5) : null,
            'location' => $this->location,
            'description' => $this->description,
            'days_remaining' => $this->daysRemaining(),
            'is_upcoming' => $this->isUpcoming(),
            'starts_at' => $this->startsAt()->toIso8601String(),
            'subject' => new SubjectSummaryResource($this->whenLoaded('subject')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
