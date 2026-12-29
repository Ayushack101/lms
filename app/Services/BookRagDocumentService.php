<?php

namespace App\Services;

use App\Jobs\ProcessBookRagDocument;
use App\Models\Book;
use App\Models\BookRagDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Ai\Stores;

class BookRagDocumentService
{
    public function paginate(int $perPage = 10, ?string $search = null)
    {
        $query = BookRagDocument::latest()->with('book');

        if ($search) {
            $query->whereHas('book', function ($query) use ($search) {
                $query->where('book_name', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function upload(
        Book $book,
        UploadedFile $file
    ): BookRagDocument {

        if (BookRagDocument::where('book_id', $book->id)->exists()) {
            throw ValidationException::withMessages([
                'book_id' => 'A RAG document already exists for this book.',
            ]);
        }

        $fileName = Str::uuid().'.txt';

        $book_slug = Str::slug($book->book_name);

        $filePath = $file->storeAs(
            "book-rag/{$book_slug}/original",
            $fileName,
            'local'
        );

        if (! $filePath) {
            throw new \RuntimeException(
                'Unable to store the TXT file.'
            );
        }

        try {
            $ragDocument = DB::transaction(function () use ($book, $filePath) {

                return BookRagDocument::create([
                    'book_id' => $book->id,
                    'original_txt_path' => $filePath,
                    'openai_vector_store_id' => null,
                    'status' => 'pending',
                    'chapter_count' => 0,
                    'error_message' => null,
                    'processed_at' => null,
                ]);

            });

            // Dispatch after database transaction commits.
            ProcessBookRagDocument::dispatch(
                $ragDocument->id
            );

            return $ragDocument;

        } catch (\Throwable $e) {

            Storage::disk('local')->delete($filePath);

            throw $e;
        }
    }

    public function delete(int $id): void
    {
        try {
            DB::transaction(function () use ($id) {
                $ragDocument = BookRagDocument::find($id);
                if (!$ragDocument) {
                    return;
                }

                // Delete the original TXT file.
                Storage::disk('local')->delete(
                    $ragDocument->original_txt_path
                );

                // Delete the vector store if it exists.
                if ($ragDocument->openai_vector_store_id) {
                    Stores::delete(
                        $ragDocument->openai_vector_store_id
                    );
                }

                // Delete the database record.
                $ragDocument->delete();
            });
        } catch (\Throwable $e) {
            throw $e;
        }
    }


}
