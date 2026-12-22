<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/** @mixin \App\Models\Assignment */
class AssignmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isOverdue = $this->isOverdue();

        return [
            'id' => $this->id,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->due_date?->toIso8601String(),
            'priority' => $this->priority,
            'status' => $this->status,
            'completed_at' => $this->completed_at?->toIso8601String(),
            'is_overdue' => $isOverdue,
            'attachment_name' => $this->attachment_name,
            'has_attachment' => ! empty($this->attachment_path),
            'attachment_url' => $this->attachment_path ? Storage::disk('public')->url($this->attachment_path) : null,
            'days_until_due' => $this->due_date
                ? (int) Carbon::today()->diffInDays($this->due_date->copy()->startOfDay(), false)
                : null,
            'subject' => new SubjectSummaryResource($this->whenLoaded('subject')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
