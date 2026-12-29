<?php

namespace App\Http\Controllers;

use App\Http\Requests\CodingLanguage\UpdateLanguageRequest;
use App\Models\CodingLanguage;
use App\Services\BoardService;
use App\Services\BookService;
use App\Services\CodingLanguageService;
use App\Services\SeriesService;
use App\Services\SubjectService;
use Illuminate\Http\Request;

class CodeLanguageController extends Controller
{
    public function __construct(private CodingLanguageService $codingLanguageService, private BookService $bookService, private SubjectService
    $subjectService, private   SeriesService $seriesService, private BoardService $boardService) {}

    public function  index(Request $request)
    {
        $codingLanguages =  $this->codingLanguageService->paginate(10, $request->search);;
        $books = $this->bookService->all();
        return view("pages.admin.CodingLanguages.index", [
            "codingLanguages" => $codingLanguages,
            'books' => $books
        ]);
    }
    public function creatPage()
    {
        $boards = $this->boardService->all();
        $series = $this->seriesService->getAllSeries();
        $subjects = $this->subjectService->all();
        $books = $this->bookService->all();
        return view('pages.admin.CodingLanguages.create', [
            'boards' => $boards,
            'series' => $series,
            'subjects' => $subjects,
            'books' => $books,
        ]);
    }


    public function store(Request $request)
    {
        $this->codingLanguageService->create($request->all());
        return redirect()->back()->with('success', 'Language created successfully.');
    }
    public function editLangauge(int $id)
    {
        $boards = $this->boardService->all();
        $series = $this->seriesService->getAllSeries();
        $subject = $this->subjectService->all();
        $codingLanguage = $this->codingLanguageService->find($id);
        $books = $this->bookService->all();

        return view('pages.admin.CodingLanguages.edit', [
            'boards' => $boards,
            'series' => $series,
            'subject' => $subject,
            'codingLanguage' => $codingLanguage,
            'books' => $books,
        ]);
    }
    public function update(int $id, UpdateLanguageRequest $request)
    {
        $this->codingLanguageService->edit($id, $request->validated());
        return redirect()->back()->with('success', 'Language updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->codingLanguageService->delete($id);
        return redirect()->back()->with('success', 'language deleted successfully.');
    }
}
