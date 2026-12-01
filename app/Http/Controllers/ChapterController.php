<?php

namespace App\Http\Controllers;

use App\Http\Requests\Chapter\StoreChapterRequest;
use App\Http\Requests\Chapter\UpdateChapterRequest;
use App\Models\Series;
use App\Services\BoardService;
use App\Services\BookService;
use App\Services\ChapterSerivece;
use App\Services\SeriesService;
use App\Services\SubjectService;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    //

     public function __construct(private ChapterSerivece $chapterSerivece, private BookService $bookService, private SubjectService $subjectService, private   SeriesService $seriesService, private BoardService $boardService ){

     }


     public function index(Request $request){

        $books = $this->bookService->all();
        $chapters = $this->chapterSerivece->paginate(10, $request->search);
        return view('pages.admin.chapters.index',[
            'books' => $books,
            'chapters' => $chapters
        ]);
     }

      public function CreatePage(){
        $boards = $this->boardService->all();
        $series = $this->seriesService->getAllSeries();
        $subjects = $this->subjectService->all();
        $books = $this->bookService->all();
        return view('pages.admin.chapters.create', [
            'boards' => $boards,
            'series' => $series,
            'subjects' => $subjects,
            'books' => $books,
        ]);
      }

     public function createChapter(StoreChapterRequest $request){
        $this->chapterSerivece->create($request->validated());
        return redirect()->route('chapters.index')->with('success', 'Chapters created successfully.');
     }
        public function editChapter(int $id)
        {
            $boards = $this->boardService->all();
            $series = $this->seriesService->getAllSeries();
            $subject = $this->subjectService->all();
            $chapter = $this->chapterSerivece->find($id);
            $books = $this->bookService->all();

            return view('pages.admin.chapters.edit', [
                'boards' => $boards,
                'series' => $series,
                'subject' => $subject,
                'chapter' => $chapter,
                'books' => $books,
            ]);
        }

        public function update(int $id, UpdateChapterRequest $request){
            $this->chapterSerivece->edit($id, $request->validated());
            return redirect()->back()->with('success', 'Chapters updated successfully.');
        }
        public function destroy(int $id){
            $this->chapterSerivece->delete($id);
            return redirect()->back()->with('success', 'Chapters deleted successfully.');
        }


}
