<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('upload subject lookup returns only subjects belonging to the selected series', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $boardId = DB::table('boards')->insertGetId(['board_name' => 'Board A']);
    $seriesId = DB::table('series')->insertGetId(['series_name' => 'Series A', 'board_id' => $boardId]);
    $otherSeriesId = DB::table('series')->insertGetId(['series_name' => 'Series B', 'board_id' => $boardId]);
    $emptySeriesId = DB::table('series')->insertGetId(['series_name' => 'Empty series', 'board_id' => $boardId]);

    foreach ([$seriesId, $otherSeriesId] as $index => $id) {
        DB::table('subjects')->insert([
            'subject_name' => 'Subject '.$index,
            'subject_code' => 'SUB'.$index,
            'series_id' => $id,
            'board_id' => $boardId,
        ]);
    }

    $this->getJson(route('books.content.file.subjects', ['seriesId' => $seriesId]))
        ->assertOk()->assertJsonCount(1, 'subjects')
        ->assertJsonPath('subjects.0.series_id', $seriesId)
        ->assertJsonMissing(['series_id' => $otherSeriesId]);

    $this->getJson(route('books.content.file.subjects', ['seriesId' => $emptySeriesId]))
        ->assertOk()->assertExactJson(['subjects' => []]);
});
