<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'is_admin' => (bool) $this->is_admin,
            'avatar_url' => $this->avatar_url,
            'theme' => $this->theme,
            'daily_study_goal_minutes' => $this->daily_study_goal_minutes,
            'notification_preferences' => $this->notificationPrefs(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
