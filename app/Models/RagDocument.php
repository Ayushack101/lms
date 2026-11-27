<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RagDocument extends Model
{
    protected $connection = 'pgsql';

    protected $fillable = [
        'title',
        'file_path',
        'mime_type',
        'uploaded_by',
        'status',
    ];

    public function chunks()
    {
        return $this->hasMany(RagChunk::class);
    }

}
