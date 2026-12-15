<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestTemplate extends Model
{
    //

    protected $table = 'test_templates';

    protected $fillable = [
        'test_name',
        'type',
        'description',
        'status',
        'book_id',
        'class_id',
        'chapter_id',
        'subject_id',
        'is_ai_generated',
        'creation_type'
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function teacherAiWork()
    {
        return $this->hasOne(TeacherAiWork::class, 'test_template_id');
    }
}
