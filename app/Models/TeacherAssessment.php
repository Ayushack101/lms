<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAssessment extends Model
{
    //

    protected $fillable = [
        'teacher_id',
        'test_template_id',
        'class_id',
        'section_id',
        'book_id',
        'chapter_id',
        'start_date',
        'end_date',
        'status',
        'creation_type'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    public function testTemplate()
    {
        return $this->belongsTo(TestTemplate::class);
    }
    public function class()
    {
        return $this->belongsTo(Classes::class);
    }
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    public function chapter(){
        return $this->belongsTo(Chapter::class);
    }
    public function studentAssessmentAttempts()
    {
        return $this->hasMany(StudentAssessmentAttempt::class, 'assessment_id');
    }
    public function assessmentQuestions()
    {
        return $this->hasMany(TeacherAssessmentQuestion::class, 'teacher_assessment_id', );
    }

}


