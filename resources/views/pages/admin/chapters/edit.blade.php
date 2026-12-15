@extends('layouts.app')

@section('content')

    <div class="content-wrapper">

        <!-- Content Header -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Chapter</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('chapters.index') }}">Chapter</a></li>
                            <li class="breadcrumb-item active">Edit Chapter</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Edit Chapter</h3>
                    </div>

                    {{-- Success message --}}
                    @if (session('success'))
                        <div class="alert alert-success m-3">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error message --}}
                    @if (session('error'))
                        <div class="alert alert-danger m-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('chapters.update', $chapter->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Row 1 --}}
                            <div class="row">
                                 <div class="col-md-6 mb-3">
                                    <label>Board *</label>
                                  <select class="form-control" name="board_id" id="board_id">
                                        <option value="">Select Board</option>
                                        @foreach ($boards as $board)
                                            <option value="{{ $board->id }}"
                                                @selected(old('board_id') == $board->id)>
                                                {{ $board->board_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">@error('board_id') {{ $message }} @enderror</span>
                                </div>
                                 <div class="col-md-6 mb-3">
                                    <label>Select Series *</label>
                                    <select class="form-control" name="series_id" id="series_id" disabled>
                                        <option value="">Select Series</option>
                                        @foreach ($series as $s)
                                            <option value="{{ $s->id }}"
                                                data-board-id="{{ $s->board_id }}"
                                                @selected(old('series_id') == $s->id)>
                                                {{ $s->series_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">@error('series_id') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            <div class="row">

                                  <div class="col-md-6 mb-3">
                                    <label>Select Subject *</label>
                                   <select class="form-control" name="subject_id" id="subject_id" disabled>
                                        <option value="">Select Subject</option>
                                        @foreach ($subject as $subject)
                                            <option value="{{ $subject->id }}"
                                                data-series-id="{{ $subject->series_id }}" @selected(old('subject_id') == $subject->id)>
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">@error('subject_id') {{ $message }} @enderror</span>
                                </div>
                                 <div class="col-md-6 mb-3">
                                    <label>Select Book *</label>
                                    <select class="form-control" name="book_id" id="book_id" disabled>
                                        <option value="">Select Book</option>

                                        @foreach ($books as $book)
                                            <option value="{{ $book->id }}"
                                                data-series-id="{{ $book->series_id }}"
                                                @selected(old('book_id', $chapter->book_id) == $book->id)>
                                                {{ $book->book_name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <span class="text-danger">
                                        @error('book_id') {{ $message }} @enderror
                                    </span>
                                </div>
                            </div>

                            {{-- Row 2 --}}
                            <div class="row">
                                 <div class="col-md-6 mb-3">
                                    <label>Chapter Number *</label>
                                    <input type="text" class="form-control" name="chapter_position" value="{{ old('chapter_position', $chapter->chapter_position) }}" placeholder="Chapter Number">
                                    <span class="text-danger">@error('chapter_position') {{ $message }} @enderror</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Chapter Name *</label>
                                    <input type="text" class="form-control" name="chapter_name" value="{{ old('chapter_name', $chapter->chapter_name) }}" placeholder="Chapter Name">
                                    <span class="text-danger">@error('chapter_name') {{ $message }} @enderror</span>
                                </div>

                            </div>

                            {{-- Button --}}
                            <button type="submit" class="btn btn-success">
                                Update Chapter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    @include('pages.admin.course-dropdowns', ['selectedBook' => $chapter->book])
@endpush
