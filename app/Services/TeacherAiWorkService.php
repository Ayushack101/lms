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
        public function getAiCratedTest(int $teacherId, int $testTemplateId)
        {
            $teacherAiWork = TeacherAiWork::where('teacher_id', $teacherId)
                ->where('test_template_id', $testTemplateId)
                ->first();

            if (!$teacherAiWork) {
                return response()->json([
                    'message' => 'No AI-generated test found for the given teacher and test template.'
                ], 404);
            }

            return TestTemplate::where('id', $teacherAiWork->test_template_id)
                ->where('is_ai_generated', true)
                ->with([
                    'questions',
                    'book',
                    'subject',
                    'class',
                    'chapter'
                ])
                ->first();
        }

        public function createAiWork(array $data)
        {
            DB::beginTransaction();

            try {

                // 1. Create Test Template
                $testTemplate = TestTemplate::create([
                    'test_name' => $data['test_name'],
                    'is_ai_generated' => true,
                    'type' => $data['type'],
                    'discription' => $data['description'],
                    'status' => 'active',
                    'book_id' => $data['book_id'],
                    'subject_id' => $data['subject_id'],
                    'class_id' => $data['class_id'],
                    'chapter_id' => $data['chapter_id'],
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
                ]);

                // 5. Link Questions with Teacher Assessment
                foreach ($questionIds as $questionId) {

                    teacherAssessmentQuestion::create([
                        'teacher_assessment_id' => $teacherAssessment->id,
                        'question_id' => $questionId,
                    ]);
                }

                DB::commit();

                return [
                    'test_template' => $testTemplate,
                    'teacher_assessment' => $teacherAssessment,
                    'total_questions' => count($questionIds),
                ];

            } catch (\Exception $e) {

                DB::rollBack();
                throw $e;
            }
        }

      public function updateAiWork(int $testTemplateId, int $teacherId, array $data)
      {
            DB::beginTransaction();
            try {
                // 1. Update Test Template
                $testTemplate = TestTemplate::findOrFail($testTemplateId);
                $teacherAiWork = TeacherAiWork::where('teacher_id', $teacherId)
                    ->where('test_template_id', $testTemplateId)
                    ->firstOrFail();

                    if(!$teacherAiWork){
                        throw new \Exception('Teacher AI Work not found for the given teacher and test template.');
                    }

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

                // 2. Update / Create Questions
                $questionIds = [];

                foreach ($data['questions'] as $question) {

                    if (!empty($question['id'])) {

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

                // 3. Remove deleted questions
                Question::where('test_template_id', $testTemplateId)
                    ->whereNotIn('id', $questionIds)
                    ->delete();

                // 4. Update Teacher Assessment
                $teacherAssessment = TeacherAssessment::where(
                    'test_template_id',
                    $testTemplateId
                )->first();

                if ($teacherAssessment) {

                    $teacherAssessment->update([
                        'teacher_id' => $data['teacher_id'],
                        'test_template_id' => $testTemplate->id,
                        'class_id' => $data['class_id'],
                        'section_id' => $data['section_id'],
                        'book_id' => $data['book_id'],
                        'chapter_id' => $data['chapter_id'],
                        'start_date' => $data['start_date'],
                        'end_date' => $data['end_date'],
                        'status' => $data['status'],
                    ]);

                    // 5. Update Assessment Questions
                    TeacherAssessmentQuestion::where(
                        'teacher_assessment_id',
                        $teacherAssessment->id
                    )->delete();

                    foreach ($questionIds as $questionId) {
                        TeacherAssessmentQuestion::create([
                            'teacher_assessment_id' => $teacherAssessment->id,
                            'question_id' => $questionId,
                        ]);
                    }
                }

                DB::commit();

                return $testTemplate;

            } catch (\Exception $e) {

                DB::rollBack();

                throw $e;
            }
      }
      public function deleteAiWork(int $testTemplateId, int $teacherId)
      {
        DB::beginTransaction();
        try {
                $teacherAiWork = TeacherAiWork::where('teacher_id', $teacherId)
                    ->where('test_template_id', $testTemplateId)
                    ->firstOrFail();

                    if(!$teacherAiWork){
                        throw new \Exception('Teacher AI Work not found for the given teacher and test template.');
                    }
            // 1. Delete Teacher Assessment and its questions
            $teacherAssessment = TeacherAssessment::where(
                'test_template_id',
                $testTemplateId
            )->first();

            if ($teacherAssessment) {
                TeacherAssessmentQuestion::where(
                    'teacher_assessment_id',
                    $teacherAssessment->id
                )->delete();
                $teacherAssessment->delete();
            }

            // 2. Delete Questions
            Question::where('test_template_id', $testTemplateId)->delete();

            // 3. Delete Teacher AI Work
            TeacherAiWork::where('test_template_id', $testTemplateId)->delete();

            // 4. Delete Test Template
            TestTemplate::findOrFail($testTemplateId)->delete();

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;

        }
      }

}
