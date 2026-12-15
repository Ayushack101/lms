<?php

namespace App\Http\Requests\Chapter;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateChapterRequest extends FormRequest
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
            'book_id' => 'required|exists:books,id',
            'chapter_position' => 'required|string|max:255|unique:chapters,chapter_position,'.$this->route('id').',id,book_id,'.$this->book_id,
            'chapter_name' => 'required|string|max:255|unique:chapters,chapter_name,'.$this->route('id').',id,book_id,'.$this->book_id,
        ];

    }
}
