<?php

namespace App\Services;

use App\Ai\Agents\GenerateBookQuestions;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\BookRagDocument;
use Illuminate\Validation\ValidationException;

class BookQuestionGeneratorService
{
    public function generate(array $data): array
    {
        $book = Book::find($data['book_id']);

        $chapter = Chapter::where('id', $data['chapter_id'])->where('book_id', $book->id)->first();
        if (!$chapter) {
            throw ValidationException::withMessages([
                'chapter_id' => 'Selected chapter does not belong to this book.',
            ]);
        }

        $ragDocument = BookRagDocument::where('book_id', $book->id)->where('status', 'completed')->first();
        if (!$ragDocument || !$ragDocument->openai_vector_store_id) {
            throw ValidationException::withMessages([
                'book_id' => 'This book has not been indexed for AI yet.',
            ]);
        }

        // Create the AI agent.
        $agent = new GenerateBookQuestions(
            vectorStoreId: $ragDocument->openai_vector_store_id,
            bookId: (int) $book->id,
            chapterId: (int) $chapter->id,
        );

        // Build the generation prompt.
        $prompt = sprintf(
            <<<'PROMPT'
            Generate %d questions.

            Book: %s
            Chapter: %s
            Question Type: %s
            Difficulty: %s

            First search the selected chapter using File Search.

            Generate questions only from the retrieved chapter content.
            Return the result in the required structured format.
            PROMPT,
            $data['number_of_questions'],
            $book->book_name,
            $chapter->chapter_name,
            $data['question_type'],
            $data['difficulty']
        );

        $response = $agent->prompt(
            $prompt,
            timeout: 120
        );

        return [
            'book_id' => $book->id,
            'book_name' => $book->book_name,
            'chapter_id' => $chapter->id,
            'chapter_name' => $chapter->chapter_name,
            'question_type' => $data['question_type'],
            'difficulty' => $data['difficulty'],
            'requested_count' => $data['number_of_questions'],
            'generated_count' => count($response['questions']),
            'questions' => $response['questions'],
        ];
    }
}
