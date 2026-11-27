<?php

namespace App\Http\Controllers;
use App\Services\StudentCourseServices;
use App\Http\Resources\BoardResource;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\ClassResource;
use App\Services\BoardService;
use App\Services\SubjectService;
use App\Services\BookService;
use App\Http\Resources\ContentResource;
use App\Http\Resources\ContentFilesResource;
use App\Http\Resources\SeriesResources;

class StudentCourseController extends Controller
{
    public function __construct(private StudentCourseServices $StudentCourseService, private BoardService $boardService, private SubjectService $subjectService, private BookService $bookService)
    {
    }

    public function teachersId(int $id)
    {
        return $this->StudentCourseService->getTeacherIdByStudent($id);
    }

    public function boards($student_id, int $teacher_id)
    {
        $board = $this->StudentCourseService->getBoardByTeacherID($teacher_id);
        return BoardResource::collection($board);
    }
    public function series(int $boardId, int $teacher_id){
        $series = $this->StudentCourseService->getSeriesByBoardTeacher($boardId, $teacher_id);
        return SeriesResources::collection($series);
    }

    public function subjects( int $seriesId, int $teacher_id)
    {
        $subjects = $this->StudentCourseService->getSubjectByTeacherID( $seriesId, $teacher_id);
        return SubjectResource::collection($subjects);
    }

    public function classes(int $student_id, int $teacher_id)
    {
        $class = $this->StudentCourseService->getclasskByStudentID($student_id, $teacher_id);
        return ClassResource::collection($class);
    }

    public function contents( int $teacher_id, int $subject_id,int  $class_id)
    {
        $contents = $this->StudentCourseService->getcontentsByTeacherId($teacher_id, $subject_id, $class_id);
        return ContentResource::collection($contents);
    }

    public function contentFiles(int $teacher_id, int $class_id, int $subject_id, int $content_id)
    {
        $files = $this->StudentCourseService->getContentFilesByTeacherId($teacher_id, $class_id, $subject_id, $content_id);
        return ContentFilesResource::collection($files);
    }
}
