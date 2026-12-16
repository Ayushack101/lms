<?php

namespace App\Services;

use App\Ai\Agents\AiStudyHelper;
use App\Models\AiStudyConversation;
use App\Models\BookRagDocument;
use Illuminate\Support\Str;
use Laravel\Ai\Messages\Message;

class AiStudyHelperService
{
    public function chat(array $data, int $userId)
    {
        // Existing conversation
        if (!empty($data['conversation_id'])) {
            $conversation = AiStudyConversation::where('user_id', $userId)->findOrFail($data['conversation_id']);
            $bookId = $conversation->book_id;
            $chapterId = $conversation->chapter_id;
        } else {
            $bookId = $data['book_id'];
            $chapterId = $data['chapter_id'];

            // Verify that chapter belongs to the book
            $chapterExists = AiStudyConversation::where('book_id', $bookId)->where('chapter_id', $chapterId)->exists();

            if (!$chapterExists) {
                throw new \Exception('The specified chapter does not belong to the specified book.');
            }

            $conversation = AiStudyConversation::create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'chapter_id' => $chapterId,
                'title' => Str::limit($data['message'], 60),
            ]);
        }

        $vectorStoreId = BookRagDocument::where('book_id', $bookId)->where('chapter_id', $chapterId)->value('openai_vector_store_id');

        if (!$vectorStoreId) {
            throw new \Exception('No vector store found for the specified book and chapter.');
        }

        // loading previous conversation messages
        $history = $conversation->messages()->latest('id')->get()->reverse()->map(function ($message) {
            return new Message(
                $message->role,
                $message->content
            );
        })->values()->all();

        // save user message
        $userMessage = $conversation->messages()->create([
            'role' => 'user',
            'content' => $data['message'],
        ]);

        // Initalize the AI Study Helper Agent
        $agent = new AiStudyHelper(
            vectorStoreId: $vectorStoreId,
            bookId: (int) $bookId,
            chapterId: (int) $chapterId
        );

        $response = $agent->withMessages($history)->prompt($data['message'], timeout: 120);

        $assistantMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $response->content(),
        ]);

        return [
            'conversation_id' => $conversation->id,
            'user_message' => $userMessage,
            'assistant_message' => $assistantMessage,
        ];
    }

    public function getConversations(int $userId)
    {
        return AiStudyConversation::where('user_id', $userId)->with('book:id,book_name', 'messages:id,conversation_id,role,content,created_at')->withCount('messages')->latest()->paginate(15);
    }

    public function getConversation(int $conversationId, int $userId)
    {
        return AiStudyConversation::where('user_id', $userId)->with(['book:id,book_name', 'chapter:id,chapter_name', 'messages' => function ($query) {
            $query->orderBy('id', 'asc'); }])->findOrFail($conversationId);
    }

    public function deleteConversation(int $conversationId, int $userId)
    {
        $conversation = AiStudyConversation::where('user_id', $userId)->findOrFail($conversationId);
        $conversation->delete();

        return true;
    }
}
