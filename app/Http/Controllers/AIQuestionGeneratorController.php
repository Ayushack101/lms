<?php

namespace App\Http\Controllers;
use App\Services\BookQuestionGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class AIQuestionGeneratorController extends Controller
{
    public function __construct(private BookQuestionGeneratorService $questionGeneratorService)
    {
    } 

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'book_id' => [
                'required',
                'integer',
                'exists:books,id',
            ],
            'chapter_id' => [
                'required',
                'integer',
                'exists:chapters,id',
            ],
            'number_of_questions' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
            'question_type' => [
                'required',
                Rule::in(['mcq', 'true_false', 'fill_blank', 'short_answer', 'long_answer', 'competency_based']),
            ],
            // 'difficulty' => [
            //     'required',
            //     Rule::in(['easy', 'medium', 'hard']),
            // ],
        ]);

        try {
            $data = $this->questionGeneratorService->generate($validated);

            return response()->json([
                'success' => true,
                'message' => 'Questions generated successfully.',
                'data' => $data,
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to generate questions. Please try again.',
            ], 500);
        }
    }
}
