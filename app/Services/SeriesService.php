<?php

namespace App\Services;

use App\Models\Series;
use Illuminate\Support\Facades\DB;

class SeriesService
{
    public function getAllSeries()
    {
        return Series::all();
    }

    public function createSeries(array $data)
    {
        return Series::create($data);
    }

    public function find(int $id): Series
    {
        return Series::findOrFail($id);
    }

    public function update(int $id, array $data): Series
    {
        return DB::transaction(function () use ($id, $data): Series {
            $series = Series::findOrFail($id);
            $series->update($data);
            $series->subjects()->update(['board_id' => $series->board_id]);

            return $series->fresh();
        });
    }

    public function delete(int $id): bool
    {
        $series = Series::findOrFail($id);

        return $series->delete();
    }

    public function getSeriesByBoard(int $board_id)
    {
        return Series::where('board_id', $board_id)->get();
    }
}
