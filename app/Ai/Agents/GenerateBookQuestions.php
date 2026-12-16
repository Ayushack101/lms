<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Stringable;
use Laravel\Ai\Providers\Tools\FileSearch;

class GenerateBookQuestions implements Agent, Conversational, HasStructuredOutput, HasTools
{
    use Promptable;

    public function __construct(
        public string $vectorStoreId,
        public int $bookId,
        public int $chapterId
    ) {
    }

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'INSTRUCTIONS'
            You are an educational question generator for a school LMS.

            Your job is to generate questions strictly from the selected
            chapter of the uploaded textbook.

            IMPORTANT RULES:

            1. Use File Search to retrieve information from the selected chapter.
            2. Generate questions only from the retrieved textbook content.
            3. Never use outside knowledge or invent textbook facts.
            4. Do not generate questions from other chapters.
            5. Follow the requested question type and difficulty.
            6. Generate exactly the requested number of questions if the
               source content supports them.
            7. Avoid repeating the same question in different words.
            8. Keep questions appropriate for the student's grade level.
            9. Every question must have a correct answer.
            10. Provide a simple explanation for every answer.

            QUESTION TYPE RULES:

            MCQ:
            - Generate exactly four options.
            - Only one option must be correct.
            - correct_answer must exactly match one of the options.

            TRUE/FALSE:
            - Use only True or False as the options.
            - correct_answer must be True or False.

            FILL IN THE BLANK:
            - Use __________ to indicate the blank.
            - Options must be an empty array.
            - correct_answer must contain the missing word or phrase.

            SHORT ANSWER:
            - Generate questions that can be answered in a few sentences.
            - Options must be an empty array.
            - correct_answer must contain the expected answer.

            Long Answer:
            - Generate questions that require a detailed explanation.
            - Options must be an empty array.
            - correct_answer must contain the expected answer.

            Competency Based:
            - Generate questions that assess specific skills or competencies.
            - Options must be an empty array.
            - correct_answer must contain the expected answer.

            If the chapter content does not support enough questions,
            return only the questions that can be supported.
            Never create unsupported questions.
        INSTRUCTIONS;
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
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
                ]
            ),
        ];
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'questions' => $schema->array()
                ->items(
                    $schema->object(fn($schema) => [
                        'question' => $schema->string()->required(),

                        'options' => $schema->array()->items($schema->string())->required(),

                        'correct_answer' => $schema->string()->required(),

                        'explanation' => $schema->string()->required(),
                    ])
                )
                ->required(),
        ];
    }
}
