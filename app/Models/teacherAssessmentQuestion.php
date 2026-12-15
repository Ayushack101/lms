<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teacherAssessmentQuestion extends Model
{
    //
    protected $fillable = [
        'teacher_assessment_id',
        'question_id',
    ];

    public function teacherAssessment()
    {
        return $this->belongsTo(TeacherAssessment::class, 'teacher_assessment_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function teacherAiWork()
    {
        return $this->belongsTo(TeacherAiWork::class, 'teacher_assessment_id');
    }
}
