<?php

namespace App\Http\Controllers;

use App\Http\Requests\Teacher\StoreTeacherRequest;
use App\Http\Requests\Teacher\UpdateTeacherRequest;
use App\Http\Resources\TeacherResource;
use App\Models\Series;
use App\Models\Subject;
use App\Services\BoardService;
use App\Services\BookService;
use App\Services\ClassesService;
use App\Services\SubjectService;
use App\Services\TeacherService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct(private TeacherService $teacherService, private BoardService $boardService, private SubjectService $subjectService, private BookService $bookService, private ClassesService $classesService) {}

    public function index(): View
    {
        $teacher = $this->teacherService->paginate();

        return view('pages.admin.teachers.index', [
            'teachers' => $teacher,
        ]);
    }

    public function store(StoreTeacherRequest $request)
    {
        $teacher = $this->teacherService->create($request->validated());

        return new TeacherResource($teacher);
    }

    public function edit(int $id): View
    {
        $teacher = $this->teacherService->find($id);
        $boards = $this->boardService->all();

        $selectedBoardId = old('board_id', $teacher->board_id);
        $series = Series::where('board_id', $selectedBoardId)->get();
        $selectedSeriesIds = array_intersect(
            old('series_ids', $teacher->series->modelKeys()),
            $series->modelKeys()
        );
        $subjects = Subject::where('board_id', $selectedBoardId)
            ->whereIn('series_id', $selectedSeriesIds)->get();

        // prepare old selected data
        $subjectBooks = $this->teacherService->subjectBooks($teacher->id);

        $books = $this->bookService->all();
        $classes = $this->classesService->all();

        return view('pages.admin.teachers.edit', [
            'teacher' => $teacher,
            'boards' => $boards,
            'subjects' => $subjects,
            'books' => $books,
            'subjectBooks' => $subjectBooks,
            'classes' => $classes,
            'series' => $series,
            'selectedSeriesIds' => $selectedSeriesIds,
        ]);
    }

    public function update(UpdateTeacherRequest $request, int $id): RedirectResponse
    {
        $this->teacherService->update($id, $request->validated());

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->teacherService->delete($id);

        return redirect()->back()->with('success', 'Teacher deleted successfully.');
    }

    // API Methods
    public function apiIndex()
    {
        $teachers = $this->teacherService->all();

        return TeacherResource::collection($teachers);
    }

    public function apiShow(int $id)
    {
        $teacher = $this->teacherService->find($id);

        return new TeacherResource($teacher);
    }

    public function getSeriesByBoard(int $boardId): JsonResponse
    {
        $series = Series::where('board_id', $boardId)->get();

        return response()->json($series);
    }

    public function getSubjectsBySeries(Request $request): JsonResponse
    {
        $data = $request->validate([
            'board_id' => ['required', 'integer'],
            'series_ids' => ['required', 'array'],
            'series_ids.*' => ['required', 'integer'],
        ]);
        $subjects = Subject::where('board_id', $data['board_id'])
            ->whereIn('series_id', $data['series_ids'])->get();

        return response()->json($subjects);
    }
}
