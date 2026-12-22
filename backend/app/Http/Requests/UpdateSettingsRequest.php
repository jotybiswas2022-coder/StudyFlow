<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => ['sometimes', 'in:light,dark'],
            'daily_study_goal_minutes' => ['sometimes', 'integer', 'min:5', 'max:720'],
            'notification_preferences' => ['sometimes', 'array'],
            'notification_preferences.assignment_deadlines' => ['sometimes', 'boolean'],
            'notification_preferences.overdue_assignments' => ['sometimes', 'boolean'],
            'notification_preferences.exam_reminders' => ['sometimes', 'boolean'],
            'notification_preferences.schedule_reminders' => ['sometimes', 'boolean'],
            'notification_preferences.daily_goals' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'daily_study_goal_minutes.min' => 'The daily goal must be at least 5 minutes.',
            'daily_study_goal_minutes.max' => 'The daily goal must not exceed 720 minutes (12 hours).',
        ];
    }
}
