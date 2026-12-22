<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\StudySession */
class StudySessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject_id' => $this->subject_id,
            'started_at' => $this->started_at?->toIso8601String(),
            'ended_at' => $this->ended_at?->toIso8601String(),
            'duration_minutes' => $this->duration_minutes,
            'session_type' => $this->session_type,
            'completed' => (bool) $this->completed,
            'subject' => new SubjectSummaryResource($this->whenLoaded('subject')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
