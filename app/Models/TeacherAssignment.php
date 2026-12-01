<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAssignment extends Model
{
    //
  protected   $table = 'teacher_assignments';
    protected $fillable = [
                'assignment_name',
                'teacher_id',
                'book_id',
                'class_id',
                'section_id',
                'end_date',
                'status',
                'chapter_id',
                ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function chapter(){
        return $this->belongsTo(Chapter::class);
    }
      public function assignmentQuestions()
    {
        return $this->hasMany(AssignmentQuestion::class,  'assignment_id'  );
    }
    public function studentattempts()
    {
        return $this->hasMany(StudentAssignmentAttempt::class,  'assignment_id' );
    }

}
