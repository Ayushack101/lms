<?php

namespace App\Services;
use App\Models\TestTemplate;
use App\Models\TeacherAssessment;
use App\Models\StudentAssessmentAttempt;
use App\Models\StudentAssessmentAnswer;
use App\Models\teacherAssessmentQuestion;
use Illuminate\Support\Facades\DB;

class StudentAssessmentService
{

    public function getStudentAssessment(int $TeacherId, int $class_id, int $sectionId)
    {
         $getStudentAssessment = TeacherAssessment::where(['teacher_id' => $TeacherId, 'class_id' => $class_id, 'section_id' => $sectionId, 'status' => 'active'])->with('studentAssessmentAttempts', 'testTemplate.chapter' , 'book')->get();
        return $getStudentAssessment;
    }


public function getQuestionsByAssessmentId(int $assessmentId)
{
    return teacherAssessmentQuestion::with('question')
        ->where('teacher_assessment_id', $assessmentId)
        ->get();
}




public function attemptAssessment(int $assessmentId, int $studentId, array $answers)
{
    DB::beginTransaction();

    try {

        $assessment = TeacherAssessment::findOrFail($assessmentId);

        $assessmentQuestions = TeacherAssessmentQuestion::where(
            'teacher_assessment_id',
            $assessmentId
        )->with('question')->get();

        $questions = [];

        foreach ($assessmentQuestions as $item) {
            $questions[$item->question->id] = $item->question;
        }

        if (empty($questions)) {
            return response()->json([
                'message' => 'No questions found for this assessment.'
            ], 422);
        }

        $template = TestTemplate::findOrFail($assessment->test_template_id);

        // Validate submitted questions
        foreach ($answers as $answer) {

            $questionId = $answer['question_id'];

            if (!isset($questions[$questionId])) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Question ID does not belong to this assessment.'
                ], 422);
            }
        }

        // Calculate total marks
        $totalMarks = 0;

        foreach ($questions as $question) {
            $totalMarks += $question->marks;
        }

        // Create student attempt
        $attempt = StudentAssessmentAttempt::create([
            'student_id' => $studentId,
            'test_template_id' => $template->id,
            'total_marks' => $totalMarks,
            'obtained_marks' => 0,
            'assessment_id' => $assessment->id,
            'is_submitted' => 'submitted'
        ]);

        $obtainedMarks = 0;

        // Save student answers
        foreach ($answers as $answer) {

            $question = $questions[$answer['question_id']];

            if ($answer['answer'] === null) {
                $isCorrect = 0;
                $marks = 0;
            } else {
                $isCorrect = $answer['answer'] == $question->answer;
                $marks = $isCorrect ? $question->marks : 0;
            }

            $obtainedMarks += $marks;

            StudentAssessmentAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer' => $answer['answer'],
                'is_correct' => $isCorrect,
                'marks_obtained' => $marks,
            ]);
        }

        // Update obtained marks
        $attempt->update([
            'obtained_marks' => $obtainedMarks
        ]);

        DB::commit();

        return [
            'message' => 'Assessment submitted successfully',
            'total_marks' => $totalMarks,
            'obtained_marks' => $obtainedMarks,
        ];

    } catch (\Throwable $e) {

        DB::rollBack();

        throw $e;
    }
}


    public function getAnswerByAttemptId($attemptId)
    {
    $answers = StudentAssessmentAnswer::where('attempt_id', $attemptId)->with('question')->get();
    return $answers;
    }

}





