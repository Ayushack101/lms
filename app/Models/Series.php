<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = [
        'series_name',
        'board_id',
    ];

    public function boards()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'series_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'series_teacher');
    }
}
