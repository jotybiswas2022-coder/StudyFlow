<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NoteRequest extends FormRequest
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
            'content' => ['nullable', 'string', 'max:50000'],
            'is_pinned' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'content.max' => 'The note content must not exceed 50,000 characters.',
        ];
    }
}
