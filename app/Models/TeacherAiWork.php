<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAiWork extends Model
{
    protected $table = 'teacher_ai_work';

    protected $fillable = [
        'teacher_id',
        'test_template_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function testTemplate()
    {
        return $this->belongsTo(TestTemplate::class);
    }

    public function assessmentQuestions()
    {
        return $this->hasMany(TeacherAssessmentQuestion::class, 'teacher_assessment_id');
    }
}
