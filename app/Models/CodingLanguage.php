<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodingLanguage extends Model
{
    //
    protected $fillable = [
        'language_name',
        'book_id',
    ];

     public function teacher(){
        return $this->belongsTo(Teacher::class);
     }
     public function book(){
        return $this->belongsTo(Book::class);
     }
     public function student(){
        return $this->belongsTo(Student::class);
     }
     
}
