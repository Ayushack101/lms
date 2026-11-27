<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('teacher dropdowns filter series by board and subjects by selected series', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));

    $boardId = DB::table('boards')->insertGetId(['board_name' => 'Board A']);
    $otherBoardId = DB::table('boards')->insertGetId(['board_name' => 'Board B']);
    $seriesId = DB::table('series')->insertGetId(['series_name' => 'Series A', 'board_id' => $boardId]);
    $secondSeriesId = DB::table('series')->insertGetId(['series_name' => 'Series B', 'board_id' => $boardId]);
    $otherSeriesId = DB::table('series')->insertGetId(['series_name' => 'Series C', 'board_id' => $otherBoardId]);

    foreach ([$seriesId, $secondSeriesId, $otherSeriesId] as $index => $id) {
        DB::table('subjects')->insert([
            'subject_name' => 'Subject '.$index,
            'subject_code' => 'SUB'.$index,
            'series_id' => $id,
            'board_id' => $id === $otherSeriesId ? $otherBoardId : $boardId,
        ]);
    }

    $this->getJson(route('teachers.series', ['boardId' => $boardId]))
        ->assertOk()->assertJsonCount(2)
        ->assertJsonMissing(['id' => $otherSeriesId]);

    $this->getJson(route('teachers.subjects', ['board_id' => $boardId, 'series_ids' => [$seriesId]]))
        ->assertOk()->assertJsonCount(1)->assertJsonPath('0.series_id', $seriesId);

    $this->getJson(route('teachers.subjects', ['board_id' => $boardId, 'series_ids' => [$seriesId, $secondSeriesId, $otherSeriesId]]))
        ->assertOk()->assertJsonCount(2)->assertJsonMissing(['series_id' => $otherSeriesId]);
});
