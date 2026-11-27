<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;

class OpenAIService
{
    protected function client()
    {
        return Http::withToken(config('services.openai.key'));
    }

    public function embedding(string $text): array
    {
        $response=$this->client()
            ->post('https://api.openai.com/v1/embeddings',[
                'model'=>config('services.openai.embedding_model'),
                'input'=>$text
            ])
            ->throw()
            ->json();

        return $response['data'][0]['embedding'];
    }

    public function chat(string $question,string $context): string
    {
        $response=$this->client()
            ->post('https://api.openai.com/v1/chat/completions',[
                'model'=>config('services.openai.chat_model'),
                'messages'=>[
                    [
                        'role'=>'system',
                        'content'=>'Answer ONLY using the provided LMS context. If the answer is not in the context, say you do not know.'
                    ],
                    [
                        'role'=>'user',
                        'content'=>"Context:\n\n{$context}\n\nQuestion: {$question}"
                    ]
                ]
            ])
            ->throw()
            ->json();

        return $response['choices'][0]['message']['content'];
    }
}
