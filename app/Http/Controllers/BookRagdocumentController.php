<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\BookRagDocumentService;
use App\Services\BookService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookRagDocumentController extends Controller
{
    public function __construct(
        private BookRagDocumentService $bookRagDocumentService,
        private BookService $bookService,
    ) {}

    public function index(Request $request): View
    {
        $bookRagDocuments = $this->bookRagDocumentService->paginate(10, $request->search);

        return view('pages.admin.books-rag-documents.index', [
            'bookRagDocuments' => $bookRagDocuments,
        ]);
    }

    public function create(): View
    {
        $books = $this->bookService->all();

        return view('pages.admin.books-rag-documents.create', [
            'books' => $books,
        ]);
    }

    public function uploadTxt(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => [
                'required',
                'integer',
                'exists:books,id',
            ],
            'txt_file' => [
                'required',
                'file',
                'mimes:txt',
                'max:51200',
            ],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        $ragDocument = $this->bookRagDocumentService->upload(
            $book,
            $request->file('txt_file')
        );

        return redirect()->back()->with('success', 'Book TXT uploaded successfully. Processing has been queued.');
    }

    public function delete(int $id): RedirectResponse
    {
        $this->bookRagDocumentService->delete($id);

        return redirect()->back()->with('success', 'Book RAG document deleted successfully.');
    }
}
