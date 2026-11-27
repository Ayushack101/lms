<?php

namespace App\Services;

use App\Models\BookContentFile;
use App\Models\Content;
use App\Models\Teacher;

class TeacherCourseService
{
    public function getboardByTeacher(int $teacher_id)
    {
        $teacher = Teacher::where('id', $teacher_id)->first();

        $boards = $teacher->board()->get();

        return $boards;
    }

    public function getSeriesByBoard(int $board_id, int $teacher_id)
    {
        $teacher = Teacher::findOrFail($teacher_id);

        return $teacher->series()
            ->where('board_id', $board_id)
            ->orderBy('id', 'asc')
            ->get();
    }

    public function getSubjectsByTeacher(int $series_id, int $teacher_id)
    {
        $teacher = Teacher::findOrFail($teacher_id);

        return $teacher->subjects()->where('series_id', $series_id)->orderBy('id', 'asc')->get();
    }

    public function getBooksByTeacher(int $subject_id, int $teacher_id)
    {
        $teacher = Teacher::where('id', $teacher_id)->first();
        $books = $teacher->books()->where('subject_id', $subject_id)->orderBy('id', 'asc')->get();

        return $books;
    }

    public function getClassesByTeacher(int $book_id, int $teacher_id)
    {
        $teacher = Teacher::where('id', $teacher_id)->first();
       $classes = $teacher->books()->where('book_id', $book_id)->first()->class()->get();
        return $classes;
    }

    public function getContentsByTeacher(int $book_id, int $teacher_id)
    {
        $teacher = Teacher::where('id', $teacher_id)->first();
        $contents = $teacher->books()->where('book_id', $book_id)->first()->contents()->whereIn('allow', ['both', 'teacher'])->orderBy('id', 'asc')->get();

        return $contents;
    }

    public function getfilesByContent(int $book_id, int $content_id)
    {
        $content = Content::findOrFail($content_id);

        $files = BookContentFile::where('book_id', $book_id)->where('content_id', $content_id)->get();

        $isExtractContent = in_array(
            $content->content_name,
            ['E-book', 'Test Paper Generator']
        );

        return $files->map(function ($file) use ($isExtractContent) {

            $file->file_path = $file->file_path ? asset('storage/'.$file->file_path) : null;

            $file->extract_url = (
                $isExtractContent && $file->extract_path
            )
                ? asset('storage/'.$file->extract_path.'/'.$file->entry_file)
                : null;
            $file->thumbnail = $file->thumbnail ? asset('storage/'.$file->thumbnail) : null;

            return $file;
        });
    }
}
