@extends('layouts.app')

@section('content')

    <div class="content-wrapper">

        <!-- Content Header -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Upload Book Documents</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('books.rag.documents.index') }}">Book Documents</a></li>
                            <li class="breadcrumb-item active">Upload Book Documents</li>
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
                        <h3 class="card-title">Upload Book Documents</h3>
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
                        <form action="{{ route('books.rag.documents.upload.txt') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{-- Row 1 --}}
                            <div class="row">
                                 <div class="col-md-6 mb-3">
                                    <label>Books *</label>
                                  <select class="form-control" name="book_id" id="book_id">
                                        <option value="">Select Book</option>
                                        @foreach ($books as $book)
                                            <option value="{{ $book->id }}"
                                                @selected(old('book_id') == $book->id)>
                                                {{ $book->book_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">@error('book_id') {{ $message }} @enderror</span>
                                </div>
                                 <div class="col-md-6 mb-3">
                                    <label>Documents *</label>
                                    <input type="file" class="form-control" name="txt_file" accept=".txt">
                                    <span class="text-danger">@error('txt_file') {{ $message }} @enderror</span>
                                </div>
                            </div>
                            {{-- Button --}}
                            <button type="submit" class="btn btn-success">
                                Upload Book Documents
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
