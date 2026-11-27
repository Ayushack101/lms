<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RagChunk extends Model
{
    protected $connection = 'pgsql';

    protected $fillable = [
        'rag_document_id',
        'chunk_index',
        'page_number',
        'content',
    ];

    public function document()
    {
        return $this->belongsTo(RagDocument::class,'rag_document_id');
    }

}
