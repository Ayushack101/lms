<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiStudyMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'role',
        'content',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function conversation()
    {
        return $this->belongsTo(AiStudyConversation::class, 'conversation_id');
    }
}

 
