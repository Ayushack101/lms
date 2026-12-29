<?php

namespace App\Jobs;

use App\Models\BookRagDocument;
use App\Services\BookTxtParserService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Ai\Files\Document;
use Laravel\Ai\Stores;
use Throwable;

// 1. Read the original TXT file.
// 2. Call BookTxtParserService.
// 3. Validate all chapter matches before creating the vector store.
// 4. Save individual chapter TXT files.
// 5. Create one vector store.
// 6. Upload all chapter files with metadata.
// 7. Wait for indexing to finish.
// 8. Update the parent database record.

class ProcessBookRagDocument implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $ragDocumentId) {}

    /**
     * Execute the job.
     */
    public function handle(
        BookTxtParserService $parser
    ): void {

        $ragDocument = BookRagDocument::with('book')->findOrFail($this->ragDocumentId);

        if ($ragDocument->status === 'completed') {
            return;
        }

        $ragDocument->update([
            'status' => 'processing',
            'error_message' => null,
        ]);

        // Read original TXT file.
        $originalPath = Storage::disk('local')->path($ragDocument->original_txt_path);

        if (! file_exists($originalPath)) {
            throw new \RuntimeException(
                'Original TXT file not found.'
            );
        }

        $content = file_get_contents($originalPath); // Getting the content of the original TXT file

        if ($content === false || trim($content) === '') {
            throw new \RuntimeException(
                'Uploaded TXT file is empty.'
            );
        }

        // Parse all chapters and match existing database chapters.
        $chapters = $parser->parse(
            $content,
            $ragDocument->book_id
        );

        // Create separate TXT files for every chapter.
        $chapterFiles = [];

        foreach ($chapters as $chapter) {
            $chapterContent =
                "Chapter {$chapter['chapter_number']} : "
                . $chapter['chapter_title']
                . "\n\n"
                . trim($chapter['content']);

            $bookSlug = Str::slug($ragDocument->book->book_name);

            $chapterPath = sprintf(
                'book-rag/%s/chapters/%s/chapter_%s.txt',
                $bookSlug,
                $ragDocument->book_id,
                $chapter['chapter_id']

            );

            $saved = Storage::disk('local')->put(
                $chapterPath,
                $chapterContent
            );

            if (! $saved) {
                throw new \RuntimeException(
                    "Unable to save {$chapter['chapter_title']}."
                );
            }

            $chapterFiles[] = [
                'path' => Storage::disk('local')->path($chapterPath),
                'chapter_id' => $chapter['chapter_id'],
                'chapter_number' => $chapter['chapter_number'],
                'chapter_title' => $chapter['chapter_title'],
            ];
        }

        // Remove an incomplete store from a previous attempt.
        if ($ragDocument->openai_vector_store_id) {

            Stores::delete(
                $ragDocument->openai_vector_store_id
            );

            $ragDocument->update([
                'openai_vector_store_id' => null,
            ]);
        }

        // Create one vector store for the complete book.
        $store = Stores::create(
            name: $ragDocument->book->book_name
                . ' - Book Knowledge Base',
            description: 'Chapter-wise knowledge base for book ID '
                . $ragDocument->book_id
        );

        // Save vector store ID immediately.
        $ragDocument->update([
            'openai_vector_store_id' => $store->id,
        ]);

        // Upload each chapter separately.
        foreach ($chapterFiles as $chapterFile) {

            $document = Document::fromPath(
                $chapterFile['path']
            );

            $store->add(
                $document,
                metadata: [
                    'book_id' => (int) $ragDocument->book_id,
                    'chapter_id' => (int) $chapterFile['chapter_id'],
                    'chapter_number' => (int) $chapterFile['chapter_number'],
                ]
            );

            Log::info('Book chapter uploaded to vector store.', [
                'book_id' => $ragDocument->book_id,
                'chapter_id' => $chapterFile['chapter_id'],
                'chapter_title' => $chapterFile['chapter_title'],
            ]);
        }

        // Wait for OpenAI to finish indexing all files.
        $ready = false;

        for ($attempt = 0; $attempt < 120; $attempt++) {

            $store = Stores::get($store->id);

            if ($store->ready) {
                $ready = true;
                break;
            }

            sleep(2);
        }

        if (! $ready) {
            throw new \RuntimeException(
                'OpenAI vector store indexing is still incomplete.'
            );
        }

        // Mark the book as completed.
        $ragDocument->update([
            'status' => 'completed',
            'chapter_count' => count($chapters),
            'error_message' => null,
            'processed_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        $ragDocument = BookRagDocument::find(
            $this->ragDocumentId
        );

        if (! $ragDocument) {
            return;
        }

        // Remove incomplete vector store to avoid orphaned files.
        if ($ragDocument->openai_vector_store_id) {

            try {
                Stores::delete(
                    $ragDocument->openai_vector_store_id
                );
            } catch (Throwable $e) {
                Log::error('Unable to delete failed vector store.', [
                    'vector_store_id' => $ragDocument->openai_vector_store_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $ragDocument->update([
            'status' => 'failed',
            'openai_vector_store_id' => null,
            'error_message' => $exception->getMessage(),
        ]);

        Log::error('Book RAG processing failed.', [
            'rag_document_id' => $this->ragDocumentId,
            'error' => $exception->getMessage(),
        ]);
    }
}
