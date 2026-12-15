<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    //
    protected $fillable = [
        'book_id',
        'chapter_position',
        'chapter_name',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function testTemplates()
    {
        return $this->hasMany(TestTemplate::class);
    }
}
