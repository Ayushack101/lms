<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;

class RagService
{
    public function __construct(
        protected OpenAIService $openai
    ){}

    public function ask(string $question): array
    {
        $embedding=$this->openai->embedding($question);

        $vector='['.implode(',',$embedding).']';

        $results=DB::connection('pgsql')->select("
            SELECT
                rag_chunks.content,
                rag_chunks.page_number,
                rag_documents.title,
                rag_chunks.embedding <=> ?::vector AS score
            FROM rag_chunks
            JOIN rag_documents
                ON rag_documents.id=rag_chunks.rag_document_id
            WHERE rag_documents.status='completed'
            ORDER BY rag_chunks.embedding <=> ?::vector
            LIMIT 5
        ",[$vector,$vector]);

        $context='';

        foreach($results as $r)
        {
            $context.="Document: {$r->title}\n";
            $context.="Page: {$r->page_number}\n";
            $context.="{$r->content}\n\n";
        }

        $answer=$this->openai->chat($question,$context);

        return[
            'answer'=>$answer,
            'sources'=>$results
        ];
    }

}
