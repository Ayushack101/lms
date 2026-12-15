<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRagDocument extends Model
{
    protected $fillable = [
        'book_id',
        'original_txt_path',
        'openai_vector_store_id',
        // 'openai_file_id',
        'status',
        'chapter_count',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'processed_at' => 'datetime',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
