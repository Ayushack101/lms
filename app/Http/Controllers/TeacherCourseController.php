<?php

namespace App\Http\Controllers;

use App\Http\Resources\BoardResource;
use App\Http\Resources\BookResource;
use App\Http\Resources\ContentFilesResource;
use App\Http\Resources\ContentResource;
use App\Http\Resources\SeriesResources;
use App\Http\Resources\SubjectResource;
use App\Services\BoardService;
use App\Services\BookService;
use App\Services\ClassesService;
use App\Services\SubjectService;
use App\Services\TeacherCourseService;
use App\Services\TeacherService;

class TeacherCourseController extends Controller
{
    public function __construct(private TeacherService $teacherService, private BoardService $boardService, private SubjectService $subjectService, private BookService $bookService, private ClassesService $classesService, private TeacherCourseService $TeacherCourseService) {}

    public function boards(int $teacher_id)
    {
        $boards = $this->TeacherCourseService->getboardByTeacher($teacher_id);

        return BoardResource::collection($boards);
    }

    public function series(int $board_id, int $teacher_id)
    {
        $series = $this->TeacherCourseService->getSeriesByBoard($board_id, $teacher_id);
        // return $series;

        return SeriesResources::collection($series);
    }

    public function subjects(int $seriesId, int $teacher_id)
    {
        $subjects = $this->TeacherCourseService->getSubjectsByTeacher($seriesId, $teacher_id);

        return SubjectResource::collection($subjects);
    }

    public function books(int $subject_id, int $teacher_id)
    {
        $books = $this->TeacherCourseService->getBooksByTeacher($subject_id, $teacher_id);

        return BookResource::collection($books);
    }
    public function classes(int $book_id, int $teacher_id){
        $classes = $this->TeacherCourseService->getClassesByTeacher($book_id, $teacher_id);
        return $classes;
    }

    public function contents(int $book_id, int $teacher_id)
    {
        $contents = $this->TeacherCourseService->getContentsByTeacher($book_id, $teacher_id);

        return ContentResource::collection($contents);
    }

    public function contentFiles(int $book_id, int $content_id)
    {
        $files = $this->TeacherCourseService->getfilesByContent($book_id, $content_id);

        return ContentFilesResource::collection($files);
    }
}
