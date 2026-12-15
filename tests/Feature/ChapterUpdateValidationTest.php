<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('chapter updates check uniqueness within the selected book and ignore the current chapter', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $boardId = DB::table('boards')->insertGetId(['board_name' => 'CBSE']);
    $seriesId = DB::table('series')->insertGetId(['series_name' => 'Computer Science', 'board_id' => $boardId]);
    $subjectId = DB::table('subjects')->insertGetId([
        'subject_name' => 'Computer Genius', 'subject_code' => 'CG', 'series_id' => $seriesId, 'board_id' => $boardId,
    ]);
    $firstBookId = DB::table('books')->insertGetId(['book_name' => 'Book 1', 'subject_id' => $subjectId]);
    $secondBookId = DB::table('books')->insertGetId(['book_name' => 'Book 2', 'subject_id' => $subjectId]);
    $chapterId = DB::table('chapters')->insertGetId([
        'book_id' => $firstBookId, 'chapter_position' => '1', 'chapter_name' => 'Keyboard',
    ]);
    DB::table('chapters')->insert([
        'book_id' => $firstBookId, 'chapter_position' => '2', 'chapter_name' => 'Mouse',
    ]);

    $this->put(route('chapters.update', $chapterId), [
        'book_id' => $firstBookId, 'chapter_position' => '1', 'chapter_name' => 'Keyboard',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->put(route('chapters.update', $chapterId), [
        'book_id' => $secondBookId, 'chapter_position' => '2', 'chapter_name' => 'Mouse',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $this->assertDatabaseHas('chapters', [
        'id' => $chapterId, 'book_id' => $secondBookId, 'chapter_position' => '2', 'chapter_name' => 'Mouse',
    ]);

    $this->put(route('chapters.update', $chapterId), [
        'book_id' => $firstBookId, 'chapter_position' => '2', 'chapter_name' => 'Mouse',
    ])->assertSessionHasErrors(['chapter_position', 'chapter_name']);

    $this->assertDatabaseHas('chapters', ['id' => $chapterId, 'book_id' => $secondBookId]);
});
