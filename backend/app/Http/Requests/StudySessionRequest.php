<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudySessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => [
                'nullable', 'integer',
                Rule::exists('subjects', 'id')->where('user_id', $this->user()->id),
            ],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'started_at' => ['required', 'date'],
            'ended_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'session_type' => ['sometimes', Rule::in(['focus', 'short_break', 'long_break'])],
            'completed' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'duration_minutes.min' => 'A study session must be at least 1 minute long.',
            'duration_minutes.max' => 'A single study session cannot exceed 600 minutes.',
        ];
    }
}
