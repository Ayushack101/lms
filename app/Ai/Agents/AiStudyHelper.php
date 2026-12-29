<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\FileSearch;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Stringable;

class AiStudyHelper implements Agent, Conversational, HasTools
{
    use Promptable;

    public function __construct(
        public string $vectorStoreId,
        public int $bookId,
        public int $chapterId,
        public iterable $conversationMessages = []
    ) {}

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return '
            You are an AI StudyHelper for students.

            Your job is to help students understand their
            educational books and chapters.

            Follow these instructions:

            1. Use the uploaded book content as your primary
               source of information.

            2. Explain concepts in simple, student-friendly
               language.

            3. You can explain, summarize, create notes,
               examples, activities, quizzes and questions.

            4. Maintain the context of previous messages.

            5. If information is not available in the selected
               chapter, clearly tell the student.

            6. Never invent information and claim it comes
               from the uploaded book.

            7. Format answers using headings, bullet points
               and examples wherever appropriate.
        ';
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return $this->conversationMessages;
    }

    /**
     * Get the tools available to the agent.
     *
     * @return list<Agent|Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return [
            new FileSearch(
                stores: [$this->vectorStoreId],
                where: [
                    'book_id' => $this->bookId,
                    'chapter_id' => $this->chapterId,
                ],
            ),
        ];

    }
}
