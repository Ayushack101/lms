<?php

namespace App\Http\Controllers;

use App\Services\AiStudyHelperService;
use App\Services\TeacherAssessmentService;
use App\Services\TeacherCourseService;
use Illuminate\Http\Request;

class AiStudyHelperController extends Controller
{
    public function __construct(private AiStudyHelperService $aiStudyHelperService, private TeacherCourseService $teacherCourseService, private TeacherAssessmentService $teacherAssessmentService) {}

    public function chat(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => [
                'nullable',
                'integer',
                'exists:ai_study_conversations,id',
            ],
            'book_id' => [
                'required_without:conversation_id',
                'integer',
                'exists:books,id',
            ],
            'chapter_id' => [
                'required_without:conversation_id',
                'integer',
                'exists:chapters,id',
            ],
            'message' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);

        try {
            $result = $this->aiStudyHelperService->chat($validated, auth()->id());

            return response()->json([
                'success' => true,
                'message' => 'AI response generated successfully.',
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function index()
    {
        $conversations = $this->aiStudyHelperService->getConversations(auth()->id());

        return response()->json([
            'status' => true,
            'message' => 'Conversations fetched successfully.',
            'data' => $conversations,
        ]);
    }

    public function show($id)
    {
        $conversation = $this->aiStudyHelperService->getConversation($id, auth()->id());

        return response()->json([
            'status' => true,
            'message' => 'Conversation fetched successfully.',
            'data' => $conversation,
        ]);
    }

    public function destroy($id)
    {
        $this->aiStudyHelperService->deleteConversation($id, auth()->id());

        return response()->json([
            'status' => true,
            'message' => 'Conversation deleted successfully.',
        ]);
    }

    public function series(int $board_id, int $teacher_id)
    {
        return $this->teacherCourseService->getSeriesByBoard($board_id, $teacher_id);

    }

    public function subjects(int $series_id, int $teacherId)
    {
        return $this->teacherCourseService->getSubjectsByTeacher($series_id, $teacherId);
    }

    public function books(int $subjectId, int $teacherId)
    {
        return $this->teacherAssessmentService->getBooksByTeacher($subjectId, $teacherId);
    }

    public function chapters(int $bookId)
    {
        return $this->teacherAssessmentService->getChapterByBook($bookId);
    }
}
