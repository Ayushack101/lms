<?php

use App\Models\User;
use App\Services\BookContentFileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('paginated book content includes the subjects series and board names', function () {
    $boardId = DB::table('boards')->insertGetId(['board_name' => 'CBSE']);
    $seriesId = DB::table('series')->insertGetId(['series_name' => 'Learning Series', 'board_id' => $boardId]);
    $subjectId = DB::table('subjects')->insertGetId([
        'subject_name' => 'Science', 'subject_code' => 'SCI', 'series_id' => $seriesId, 'board_id' => $boardId,
    ]);
    $bookId = DB::table('books')->insertGetId(['book_name' => 'Science Book', 'subject_id' => $subjectId]);
    $contentId = DB::table('contents')->insertGetId(['content_name' => 'E-book']);
    DB::table('book_content_files')->insert([
        'title' => 'Chapter One', 'file_type' => 'pdf', 'book_id' => $bookId, 'content_id' => $contentId,
    ]);

    $file = app(BookContentFileService::class)->paginate($contentId)->first();

    expect($file->book->subject->series_id)->toBe($seriesId)
        ->and($file->book->subject->relationLoaded('series'))->toBeTrue()
        ->and($file->book->subject->series->series_name)->toBe('Learning Series')
        ->and($file->book->subject->board_id)->toBe($boardId)
        ->and($file->book->subject->relationLoaded('board'))->toBeTrue()
        ->and($file->book->subject->board->board_name)->toBe('CBSE');

    $this->actingAs(User::factory()->create(['role' => 'admin']));

    foreach ([
        route('books.create'),
        route('books.edit', $bookId),
        route('books.content.file.create', $contentId),
        route('books.content.file.edit', $file->id),
    ] as $url) {
        $this->get($url)->assertOk()->assertSee('Loading subjects...')->assertSee('loadSeries(initial.series)', false);
    }

    expect(app(BookContentFileService::class)->findWithSubjectAndBoard($file->id)->book->subject->series_id)
        ->toBe($seriesId);
});
