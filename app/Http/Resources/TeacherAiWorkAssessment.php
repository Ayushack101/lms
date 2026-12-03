<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherAiWorkAssessment extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'teacher_id' => $this->teacher_id,
            'test_template_id' => $this->test_template_id,
            'is_ai_generated' => $this->is_ai_generated,
            'status' => $this->status,
            'type' => $this->type,
            'book_id' => $this->book_id,
            'subject_id' => $this->subject_id,
            'class_id' => $this->class_id,
            'chapter_id' => $this->chapter_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
