<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('subject edit preserves the saved board and series after changing boards', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $oldBoardId = DB::table('boards')->insertGetId(['board_name' => 'CBSE']);
    $newBoardId = DB::table('boards')->insertGetId(['board_name' => 'ICSE']);
    $oldSeriesId = DB::table('series')->insertGetId(['series_name' => 'Hindi CBSE', 'board_id' => $oldBoardId]);
    $newSeriesId = DB::table('series')->insertGetId(['series_name' => 'Hindi ICSE', 'board_id' => $newBoardId]);
    $subjectId = DB::table('subjects')->insertGetId([
        'subject_name' => 'Hindi V1.0', 'subject_code' => '102',
        'board_id' => $oldBoardId, 'series_id' => $oldSeriesId,
    ]);
    DB::table('books')->insert(['book_name' => 'Hindi Book', 'subject_id' => $subjectId]);

    $this->from(route('subjects.edit', $subjectId))->put(route('subjects.update', $subjectId), [
        'subject_name' => 'Hindi V1.0', 'subject_code' => '102',
        'board_id' => $newBoardId, 'series_id' => $newSeriesId,
    ])->assertSessionHasNoErrors()->assertRedirect(route('subjects.edit', $subjectId));

    $this->assertDatabaseHas('subjects', [
        'id' => $subjectId, 'board_id' => $newBoardId, 'series_id' => $newSeriesId,
    ]);

    $response = $this->get(route('subjects.edit', $subjectId))->assertOk()
        ->assertViewHas('series', fn ($series) => $series->modelKeys() === [$newSeriesId]);
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    expect($xpath->evaluate('string(//select[@name="board_id"]/option[@selected]/@value)'))->toBe((string) $newBoardId)
        ->and($xpath->evaluate('string(//select[@name="series_id"]/option[@selected]/@value)'))->toBe((string) $newSeriesId);

    $this->get(route('subjects.index'))->assertOk()->assertSee('ICSE')->assertDontSee('CBSE');
    $this->get(route('books.index'))->assertOk()->assertSee('ICSE')->assertDontSee('CBSE');

    $this->withSession(['_old_input' => ['board_id' => $oldBoardId, 'series_id' => $oldSeriesId]])
        ->get(route('subjects.edit', $subjectId))->assertOk()
        ->assertViewHas('series', fn ($series) => $series->modelKeys() === [$oldSeriesId]);
});
