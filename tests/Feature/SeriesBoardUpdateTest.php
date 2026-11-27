<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('saving a series synchronizes its subjects board and the book pages', function (bool $alreadyMoved) {
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $oldBoardId = DB::table('boards')->insertGetId(['board_name' => 'Original Board']);
    $newBoardId = DB::table('boards')->insertGetId(['board_name' => 'Destination Board']);
    $seriesId = DB::table('series')->insertGetId([
        'series_name' => 'Learning Series',
        'board_id' => $alreadyMoved ? $newBoardId : $oldBoardId,
    ]);
    $otherSeriesId = DB::table('series')->insertGetId([
        'series_name' => 'Other Series', 'board_id' => $oldBoardId,
    ]);

    foreach ([$seriesId, $seriesId, $otherSeriesId] as $index => $subjectSeriesId) {
        $subjectId = DB::table('subjects')->insertGetId([
            'subject_name' => 'Subject '.$index,
            'subject_code' => 'SUB'.$index,
            'board_id' => $oldBoardId,
            'series_id' => $subjectSeriesId,
        ]);

        if ($index === 0) {
            DB::table('books')->insert(['book_name' => 'Learning Book', 'subject_id' => $subjectId]);
        }
    }

    $this->put(route('series.update', $seriesId), [
        'series_name' => 'Learning Series', 'board_id' => $newBoardId,
    ])->assertSessionHasNoErrors()->assertRedirect(route('series.index'));

    $this->assertDatabaseHas('series', ['id' => $seriesId, 'board_id' => $newBoardId]);
    expect(DB::table('subjects')->where('series_id', $seriesId)->pluck('board_id')->all())
        ->toBe([$newBoardId, $newBoardId]);
    $this->assertDatabaseHas('subjects', ['series_id' => $otherSeriesId, 'board_id' => $oldBoardId]);

    $this->get(route('subjects.index'))->assertOk()->assertSee('Destination Board');
    $this->get(route('books.index'))->assertOk()->assertSee('Destination Board')->assertDontSee('Original Board');
})->with([false, true]);
