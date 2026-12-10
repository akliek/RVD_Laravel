<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Unlike on creation, an existing task may keep a due date that is already
     * in the past, so the "after_or_equal:today" rule is not applied here.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:10'],
            'status' => ['sometimes', Rule::in(Task::STATUSES)],
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * Customized error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'description.required' => 'Please describe the task.',
            'description.min' => 'The description must be at least :min characters long.',
            'status.in' => 'The status must be one of: pending, in_progress, done.',
            'due_date.date' => 'The due date must be a valid date.',
        ];
    }
}
