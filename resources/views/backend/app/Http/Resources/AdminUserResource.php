<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class AdminUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'is_admin' => (bool) $this->is_admin,
            'avatar_url' => $this->avatar_url,
            'subjects_count' => (int) ($this->subjects_count ?? 0),
            'assignments_count' => (int) ($this->assignments_count ?? 0),
            'exams_count' => (int) ($this->exams_count ?? 0),
            'notes_count' => (int) ($this->notes_count ?? 0),
            'study_minutes' => (int) ($this->study_minutes ?? 0),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
