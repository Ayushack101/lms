<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherAiAssessmentResource extends JsonResource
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
            'test_name' => $this->testTemplate->name,
            'questions' => $this->testTemplate->questions,
            'book' => $this->testTemplate->book,
            'subject' => $this->testTemplate->subject,
            'class' => $this->testTemplate->class,
            'chapter' => $this->testTemplate->chapter,
            'is_ai_generated' => $this->testTemplate->is_ai_generated,

        ];
    }
}
