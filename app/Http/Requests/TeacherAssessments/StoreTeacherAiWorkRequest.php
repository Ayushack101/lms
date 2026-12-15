<?php

namespace App\Http\Requests\TeacherAssessments;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherAiWorkRequest extends FormRequest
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
            // Test Template
            'test_name' => 'nullable|string|max:255',
            'is_ai_generated' => 'nullable|boolean',
            'status' => 'nullable|string',
            'book_id' => 'required|exists:books,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'chapter_id' => 'required|exists:chapters,id',
            'description' => 'nullable|string',
            'type' => 'nullable|string',
            'creation_type'=> 'nullable|in:new,old',

            // Teacher AI Work
            'teacher_id' => 'required|exists:teachers,id',
            'questions' => 'required|array|min:1',

            // Teacher Assessment
            'section_id' => 'required|exists:sections,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',

        ];
    }
}
