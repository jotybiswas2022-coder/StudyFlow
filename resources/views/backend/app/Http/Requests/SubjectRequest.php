<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subject = $this->route('subject');

        return [
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required', 'string', 'max:30',
                Rule::unique('subjects', 'code')
                    ->where('user_id', $this->user()->id)
                    ->ignore($subject?->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'You already have a subject with this code.',
            'color.regex' => 'The color must be a valid hex value, for example #6366F1.',
        ];
    }
}
