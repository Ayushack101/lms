<?php

namespace App\Http\Controllers;

use App\Http\Requests\Series\StoreSeriesRequest;
use App\Http\Requests\Series\UpdateSeriesRequest;
use App\Http\Resources\SeriesResources;
use App\Services\BoardService;
use App\Services\SeriesService;

class SeriesController extends Controller
{
    public function __construct(private SeriesService $seriesService, private BoardService $boardService) {}

    public function index()
    {
        $Series = $this->seriesService->getAllSeries();

        return view('pages.admin.Series.index', [
            'Series' => $Series,
        ]);
    }

    public function getBoards()
    {
        $boards = $this->boardService->all();

        return view('pages.admin.Series.create', [
            'boards' => $boards,
        ]);
    }

    public function store(StoreSeriesRequest $request)
    {
        $this->seriesService->createSeries($request->validated());

        return redirect()->route('series.index')->with('success', 'Series created successfully.');

    }

    public function edit(int $id)
    {
        $boards = $this->boardService->all();
        $series = $this->seriesService->find($id);

        return view('pages.admin.series.edit', [
            'series' => $series,
            'boards' => $boards,
        ]);
    }

    public function update(UpdateSeriesRequest $request, int $id)
    {
        $this->seriesService->update($id, $request->validated());

        return redirect()->route('series.index')->with('success', 'Series updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->seriesService->delete($id);

        return redirect()->route('series.index')->with('success', 'Series deleted successfully.');
    }

    public function apiIndex(int $board_id)
    {
        $series = $this->seriesService->getSeriesByBoard($board_id);

        return SeriesResources::collection($series);
    }
}
