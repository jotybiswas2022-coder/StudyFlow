<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StudyPlanRequest extends FormRequest
{
    public const TIME_REGEX = '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'subject_id' => [
                'nullable', 'integer',
                Rule::exists('subjects', 'id')->where('user_id', $this->user()->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'study_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'string', 'regex:'.self::TIME_REGEX],
            'end_time' => ['required', 'string', 'regex:'.self::TIME_REGEX],
            'is_completed' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'start_time.regex' => 'The start time must be in HH:MM format.',
            'end_time.regex' => 'The end time must be in HH:MM format.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $start = $this->normalizeTime($this->input('start_time'));
            $end = $this->normalizeTime($this->input('end_time'));

            if ($end <= $start) {
                $validator->errors()->add('end_time', 'The end time must be after the start time.');

                return;
            }

            // Check overlapping study plans on the same day for this student
            $subject = $this->route('studyPlan') ?? $this->route('study_plan');
            $conflict = $this->user()->studyPlans()
                ->whereDate('study_date', $this->input('study_date'))
                ->when($subject, fn ($q) => $q->where('id', '!=', $subject->id))
                ->where('start_time', '<', $end)
                ->where('end_time', '>', $start)
                ->orderBy('start_time')
                ->first();

            if ($conflict) {
                $validator->errors()->add(
                    'start_time',
                    'This time slot overlaps with "'.$conflict->title.'" ('
                    .Carbon::parse($conflict->start_time)->format('g:i A').' – '
                    .Carbon::parse($conflict->end_time)->format('g:i A').'). Choose another time.'
                );
            }
        });
    }

    private function normalizeTime(string $time): string
    {
        return substr($time, 0, 5).':00';
    }
}
