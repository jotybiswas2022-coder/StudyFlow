<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'subject_id' => [
                'nullable', 'integer',
                Rule::exists('subjects', 'id')->where('user_id', $this->user()->id),
            ],
            'exam_date' => ['required', 'date_format:Y-m-d'],
            'exam_time' => ['nullable', 'string', 'regex:'.StudyPlanRequest::TIME_REGEX],
            'location' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'exam_time.regex' => 'The exam time must be in HH:MM format.',
        ];
    }
}
