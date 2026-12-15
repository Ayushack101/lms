<?php

namespace App\Services;

use App\Models\Question;
use App\Models\TeacherAiWork;
use App\Models\TeacherAssessment;
use App\Models\teacherAssessmentQuestion;
use App\Models\TestTemplate;
use Illuminate\Support\Facades\DB;

class TeacherAiWorkService
{
    /**
     * Create a new class instance.
     */
    public function getTestsByBook(int $chapterId, int $teacherId)
    {
        $tests = TestTemplate::where('chapter_id', $chapterId)
            ->where('is_ai_generated', true)
            ->whereHas('teacherAiWork', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->with('questions', 'teacherAiWork')
            ->get();

        return $tests;
    }

    public function getAiallassignedTest(int $teacher_id)
    {
        return TeacherAssessment::where('teacher_id', $teacher_id)
            ->whereHas('testTemplate', function ($query) {
                $query->where('is_ai_generated', true);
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

    // New Creation
    public function createAiWork(array $data)
    {
        DB::beginTransaction();
        try {

            // 1. Create Test Template
            $testTemplate = TestTemplate::create([
                'test_name' => $data['type'] ?? null,
                'is_ai_generated' => true,
                'type' => $data['type'],
                'discription' => $data['description'] ?? null,
                'status' => 'active',
                'book_id' => $data['book_id'],
                'subject_id' => $data['subject_id'],
                'class_id' => $data['class_id'],
                'chapter_id' => $data['chapter_id'],
                'creation_type'=> 'new'
            ]);

            // 2. Create Teacher AI Work
            TeacherAiWork::create([
                'teacher_id' => $data['teacher_id'],
                'test_template_id' => $testTemplate->id,
            ]);

            // 3. Create Questions
            $questionIds = [];

            foreach ($data['questions'] as $question) {

                $createdQuestion = Question::create([
                    'question' => $question['question'],
                    'a' => $question['a'] ?? null,
                    'b' => $question['b'] ?? null,
                    'c' => $question['c'] ?? null,
                    'd' => $question['d'] ?? null,
                    'answer' => $question['answer'] ?? null,
                    'marks' => $question['marks'] ?? 1,
                    'test_template_id' => $testTemplate->id,
                ]);

                $questionIds[] = $createdQuestion->id;
            }

            // 4. Create Teacher Assessment
            $teacherAssessment = TeacherAssessment::create([
                'teacher_id' => $data['teacher_id'],
                'test_template_id' => $testTemplate->id,
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'book_id' => $data['book_id'],
                'chapter_id' => $data['chapter_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => 'pending',
                'creation_type'=> 'new'
            ]);

            // 5. Link Questions with Teacher Assessment
            foreach ($questionIds as $questionId) {

                teacherAssessmentQuestion::create([
                    'teacher_assessment_id' => $teacherAssessment->id,
                    'question_id' => $questionId,
                ]);
            }

            DB::commit();

            return response()->json([
                'test_template' => $testTemplate,
                'teacher_assessment' => $teacherAssessment,
                'questions' => $questionIds,
                'message' => 'Teacher AI Work and associated data created successfully.',
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();
            throw $e;
        }
    }

    public function updateAiWork(int $teacherId, int $testTemplateId, array $data)
    {
        DB::beginTransaction();

        try {
            // 1. Check Teacher AI Work
            $teacherAiWork = TeacherAiWork::where('teacher_id', $teacherId)
                ->where('test_template_id', $testTemplateId)
                ->firstOrFail();

            // 2. Get Test Template
            $testTemplate = TestTemplate::findOrFail($testTemplateId);

            // 3. Update Test Template
            $testTemplate->update([
                'test_name' => $data['test_name'],
                'is_ai_generated' => true,
                'type' => $data['type'],
                'description' => $data['description'],
                'status' => $data['status'],
                'book_id' => $data['book_id'],
                'subject_id' => $data['subject_id'],
                'class_id' => $data['class_id'],
                'chapter_id' => $data['chapter_id'],
            ]);

            // 4. Update / Create Questions
            $questionIds = [];

            foreach ($data['questions'] ?? [] as $question) {

                if (! empty($question['id'])) {

                    $existingQuestion = Question::where('id', $question['id'])
                        ->where('test_template_id', $testTemplateId)
                        ->firstOrFail();

                    $existingQuestion->update([
                        'question' => $question['question'],
                        'a' => $question['a'] ?? null,
                        'b' => $question['b'] ?? null,
                        'c' => $question['c'] ?? null,
                        'd' => $question['d'] ?? null,
                        'answer' => $question['answer'] ?? null,
                        'marks' => $question['marks'] ?? 1,
                    ]);

                    $questionIds[] = $existingQuestion->id;
                } else {

                    $newQuestion = Question::create([
                        'question' => $question['question'],
                        'a' => $question['a'] ?? null,
                        'b' => $question['b'] ?? null,
                        'c' => $question['c'] ?? null,
                        'd' => $question['d'] ?? null,
                        'answer' => $question['answer'] ?? null,
                        'marks' => $question['marks'] ?? 1,
                        'test_template_id' => $testTemplateId,
                    ]);

                    $questionIds[] = $newQuestion->id;
                }
            }

            // 5. Delete questions removed from the request
            Question::where('test_template_id', $testTemplateId)
                ->whereNotIn('id', $questionIds)
                ->delete();

            // 6. Find Teacher Assessment
            $teacherAssessment = TeacherAssessment::where('teacher_id', $teacherId)
                ->where('test_template_id', $testTemplateId)
                ->where('section_id', $data['section_id'])
                ->first();

            // 7. Update or Create Teacher Assessment
            if ($teacherAssessment) {

                $teacherAssessment->update([
                    'class_id' => $data['class_id'],
                    'section_id' => $data['section_id'],
                    'book_id' => $data['book_id'],
                    'chapter_id' => $data['chapter_id'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'status' => $data['status'],
                ]);
            } else {

                $teacherAssessment = TeacherAssessment::create([
                    'teacher_id' => $teacherId,
                    'test_template_id' => $testTemplateId,
                    'class_id' => $data['class_id'],
                    'section_id' => $data['section_id'],
                    'book_id' => $data['book_id'],
                    'chapter_id' => $data['chapter_id'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'status' => $data['status'],
                ]);
            }

            // 8. Update Assessment Questions
            teacherAssessmentQuestion::where(
                'teacher_assessment_id',
                $teacherAssessment->id
            )->delete();

            foreach ($questionIds as $questionId) {
                teacherAssessmentQuestion::create([
                    'teacher_assessment_id' => $teacherAssessment->id,
                    'question_id' => $questionId,
                ]);
            }

            DB::commit();

            return response()->json([
                'test_template' => $testTemplate,
                'teacher_assessment' => $teacherAssessment,
                'questions' => $questionIds,
                'message' => 'Teacher AI Work updated successfully.',
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    public function deleteAiWork(int $teacherId, int $assessmentId)
    {
        DB::beginTransaction();

        try {
            // Find teacher assessment
            $teacherAssessment = TeacherAssessment::where('id', $assessmentId)->where('teacher_id', $teacherId)->first();

            if ($teacherAssessment) {

                // Delete assessment questions (pivot records only)
                teacherAssessmentQuestion::where(
                    'teacher_assessment_id',
                    $teacherAssessment->id
                )->delete();

                // Delete teacher assessment
                $teacherAssessment->delete();
            }

            DB::commit();

            return response()->json([
                'message' => 'Teacher assessment deleted successfully.',
            ]);
        } catch (\Exception $e) {

            DB::rollBack();
            throw $e;
        }
    }
}
