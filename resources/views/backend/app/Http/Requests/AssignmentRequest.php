<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title' => ['required', 'string', 'max:180'],
            'subject_id' => [
                'nullable', 'integer',
                Rule::exists('subjects', 'id')->where('user_id', $this->user()->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'due_date' => ['required', 'date'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => [$isUpdate ? 'sometimes' : 'required', Rule::in(['pending', 'in_progress', 'completed'])],
            'attachment' => ['nullable', 'file', 'extensions:pdf,doc,docx,ppt,pptx,txt,zip,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'attachment.extensions' => 'The attachment must be a PDF, Word, PowerPoint, text, ZIP, JPG or PNG file.',
            'attachment.max' => 'The attachment must not be larger than 5 MB.',
        ];
    }
}
