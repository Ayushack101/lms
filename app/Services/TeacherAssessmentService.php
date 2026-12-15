<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\StudentAssessmentAnswer;
use App\Models\StudentAssessmentAttempt;
use App\Models\Teacher;
use App\Models\TeacherAssessment;
use App\Models\teacherAssessmentQuestion;
use App\Models\TestTemplate;
use Illuminate\Support\Facades\DB;

class TeacherAssessmentService
{
    public function getBooksByTeacher(int $subjectId, int $teacher_id)
    {
        $teacher = Teacher::where('id', $teacher_id)->first();
        $books = $teacher->books()->where('subject_id', $subjectId)->with('class')->orderBy('id', 'asc')->get();

        return $books;
    }

    public function getClassByBookId(int $bookId)
    {
        $class = Book::where('id', $bookId)->first()->class()->pluck('class')->toArray();

        return $class;
    }

    public function getChapterByBook(int $bookId)
    {
        $chapter = Chapter::where('book_id', $bookId)->get();

        return $chapter;
    }

    public function getTestsByBook(int $chapter_id)
    {
        $tests = TestTemplate::where('chapter_id', $chapter_id)->where('is_ai_generated', false)->with('questions')->get();

        return $tests;
    }

    public function teacherAssignAssessment(array $data)
    {
        DB::beginTransaction();

        try {


            $assessment = TeacherAssessment::where([
                'test_template_id' => $data['test_template_id'],
                'section_id' => $data['section_id'],
            ])->first();

            if ($assessment) {
                DB::rollBack();

                return response()->json([
                    'message' => 'This test is already assigned to this section.',
                ], 422);
            }

            // 1. Create teacher assessment
            $teacherAssessment = TeacherAssessment::create([
                'teacher_id' => $data['teacher_id'],
                'test_template_id' => $data['test_template_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'book_id' => $data['book_id'],
                'chapter_id' => $data['chapter_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'],
                'creation_type'=> $data['creation_type'] ?? 'old'
            ]);

            // 2. Insert selected questions
            foreach ($data['question_ids'] as $questionId) {

                teacherAssessmentQuestion::create([
                    'teacher_assessment_id' => $teacherAssessment->id,
                    'question_id' => $questionId,
                ]);
            }

            DB::commit();

            return $teacherAssessment;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    public function getAssessmentByTeacher(int $teacher_id)
    {
        return TeacherAssessment::where('teacher_id', $teacher_id)
            ->whereHas('testTemplate', function ($query) {
                $query->where('is_ai_generated', false);
            })
            ->with([
                'testTemplate',
                'class',
                'book',
                'section',
                'chapter',
                'assessmentQuestions.question',
            ])
            ->get();
    }

    public function editAssessment(int $id, array $data)
    {
        DB::beginTransaction();

        try {

            $assessment = TeacherAssessment::findOrFail($id);

            // Update assessment details
            $assessment->update([
                'teacher_id' => $data['teacher_id'] ?? $assessment->teacher_id,
                'test_template_id' => $data['test_template_id'] ?? $assessment->test_template_id,
                'class_id' => $data['class_id'] ?? $assessment->class_id,
                'section_id' => $data['section_id'] ?? $assessment->section_id,
                'book_id' => $data['book_id'] ?? $assessment->book_id,
                'chapter_id' => $data['chapter_id'] ?? $assessment->chapter_id,
                'start_date' => $data['start_date'] ?? $assessment->start_date,
                'end_date' => $data['end_date'] ?? $assessment->end_date,
                'status' => $data['status'] ?? $assessment->status,
            ]);

            // Update selected questions if provided
            if (isset($data['question_ids'])) {
                $assessment->assessmentQuestions()->delete();

                foreach ($data['question_ids'] as $questionId) {
                    $assessment->assessmentQuestions()->create([
                        'question_id' => $questionId,
                    ]);
                }
            }

            DB::commit();

            return $assessment->load('assessmentQuestions.question');

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    public function deleteAssessment(int $id)
    {
        $assessment = TeacherAssessment::where('id', $id)->delete();

        return $assessment;
    }

    public function getSubmitedWork(int $teacherId, int $bookId, int $sectionId)
    {
        $assessment = TeacherAssessment::where('teacher_id', $teacherId)->where('book_id', $bookId)->where('section_id', $sectionId)
            ->with([
                'testTemplate.book', 'chapter',
                'studentAssessmentAttempts' => function ($query) {
                    $query->where('is_submitted', 'submitted')
                        ->with('answers.question', 'student');
                },
            ])
            ->get();

        return $assessment;
    }

    public function getteacherClassByTeacher(int $teacher_id)
    {
        $class = Teacher::where('id', $teacher_id)->first()->classes()->get();

        return $class;
    }

    //  ** submitted work
    public function editSubmittedWork(int $assessmentId, int $studentId, array $data)
    {
        $attempt = StudentAssessmentAttempt::where('assessment_id', $assessmentId)->where('student_id', $studentId)->first();
        if (! $attempt) {
            return response()->json([
                'message' => 'Assessment attempt not found',
            ], 404);
        }

        $template = TestTemplate::where('id', $attempt->test_template_id)->with('questions')->first();

        $questions = $template->questions;

        $obtainedMarks = 0;

        foreach ($data['answers'] as $answer) {

            $question = $questions->find($answer['question_id']);

            if (! $question) {
                return response()->json([
                    'message' => 'Question ID '.$answer['question_id'].' does not belong to this assessment test template',
                ], 422);
            }

            $isCorrect = $answer['marks_obtained'] > 0;

            StudentAssessmentAnswer::where('attempt_id', $attempt->id)
                ->where('question_id', $answer['question_id'])
                ->update([
                    'marks_obtained' => $answer['marks_obtained'],
                    'is_correct' => $isCorrect,
                ]);

            $obtainedMarks += $answer['marks_obtained'];
        }

        $attempt->update([
            'obtained_marks' => $obtainedMarks,
            'is_teacher_checked' => 'checked',
        ]);

        return response()->json([
            'message' => 'Submitted work updated successfully',
        ]);
    }
}
