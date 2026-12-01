<?php

namespace App\Http\Requests\TeacherAssignment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'teacher_id' => 'required|exists:teachers,id',
            'book_id' => 'required|exists:books,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'assignment_name' => 'required|string|max:255',
            'end_date' => 'required|date',
            'status' => 'nullable|in:active,pending',
            'chapter_id' => 'required|exists:chapters,id',

            // Questions
            'questions' => 'required|array',
        ];
    }
}
