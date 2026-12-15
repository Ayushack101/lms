<?php

namespace App\Services;

use App\Models\Chapter;
use RuntimeException;

// Detect chapter boundaries using the braces in your TXT structure.
// Match each extracted chapter with the existing database chapter record.

// [
//     'chapter_number' => 1,
//     'chapter_title' => 'Computer–A Smart Machine',
// ]

class BookTxtParserService
{
    public function parse(string $content, int $bookId): array
    {
        $lines = preg_split('/\R/u', $content);

        $chapters = [];
        $totalLines = count($lines);

        // Existing chapters from the book
        $existingChapters = Chapter::where('book_id', $bookId)
            ->get();

        $matchedChapters = [];

        for ($i = 0; $i < $totalLines; $i++) {
            $line = $lines[$i];

            // Detect chapter heading.
            if (!preg_match(
                '/^\s*Chapter\s+(\d+)\s*:\s*(.*?)\s*\{\s*$/u',
                $line,
                $matches
            )) {
                continue;
            }

            $chapterNumber = (int) $matches[1];
            $chapterTitle = trim($matches[2]);

            // Extract chapter content using brace depth.
            $depth = 1;
            $chapterContent = [];

            for ($j = $i + 1; $j < $totalLines; $j++) {
                $currentLine = $lines[$j];

                $depth += substr_count($currentLine, '{');
                $depth -= substr_count($currentLine, '}');

                if ($depth === 0) {
                    $i = $j;
                    break;
                }

                $chapterContent[] = $currentLine;
            }

            if ($depth !== 0) {
                throw new RuntimeException(
                    "Closing brace not found for Chapter {$chapterNumber}: {$chapterTitle}"
                );
            }

            // Match the extracted title with existing chapter.
            $normalizedTitle = $this->normalizeTitle($chapterTitle);

            $chapter = $existingChapters->first(
                fn ($item) => $this->normalizeTitle($item->chapter_name)
                    === $normalizedTitle
            );

            if (! $chapter) {
                throw new RuntimeException(
                    "Chapter not found in database: {$chapterTitle}"
                );
            }

            if (in_array($chapter->id, $matchedChapters)) {
                throw new RuntimeException(
                    "Duplicate chapter detected: {$chapterTitle}"
                );
            }

            $matchedChapters[] = $chapter->id;

            $chapters[] = [
                'chapter_id' => $chapter->id,
                'chapter_number' => $chapterNumber,
                'chapter_title' => $chapterTitle,
                'content' => implode("\n", $chapterContent),
            ];
        }

        if (empty($chapters)) {
            throw new RuntimeException(
                'No chapters were found in the uploaded TXT file.'
            );
        }

        return $chapters;
    }

    private function normalizeTitle(string $title): string
    {
        $title = str_replace(
            ['–', '—', '−'],
            '-',
            $title
        );

        $title = mb_strtolower(trim($title));

        $title = preg_replace('/[^\pL\pN]+/u', ' ', $title);

        return trim($title);
    }
}
