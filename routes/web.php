<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AssesmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BookContentFileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRagDocumentController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\CodeLanguageController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherCourseController;
use App\Models\CodingLanguage;
use Illuminate\Support\Facades\Route;

// Admin Login Routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/phpinfo', function () {
    phpinfo();
});

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        // Admin dashboard route
        Route::controller((AdminDashboardController::class))->group(function () {
            Route::get('dashboard', 'index')->name('admin.dashboard');
        });

        // Board routes
        Route::controller(BoardController::class)->group(function () {
            Route::get('boards', 'index')->name('boards.index');
            Route::get('boards/create', 'create')->name('boards.create');
            Route::post('boards', 'store')->name('boards.store');
            Route::get('boards/{id}', 'show')->name('boards.show');
            Route::get('boards/get-all', 'getAll')->name('boards.getAll');
            Route::get('boards/{id}/edit', 'edit')->name('boards.edit');
            Route::put('boards/{id}', 'update')->name('boards.update');
            Route::delete('boards/{id}', 'destroy')->name('boards.destroy');
        });

        // Series routes
        Route::controller(SeriesController::class)->group(function () {
            Route::get('series', 'index')->name('series.index');
            Route::get('series/create', 'getBoards')->name('series.create');
            Route::post('series', 'store')->name('series.store');
            Route::get('series/{id}/edit', 'edit')->name('series.edit');
            Route::put('series/{id}', 'update')->name('series.update');
            Route::delete('series/{id}', 'destroy')->name('series.destroy');
        });

        // Subject routes
        Route::controller(SubjectController::class)->group(function () {
            Route::get('subjects', 'index')->name('subjects.index');
            Route::get('subjects/create', 'create')->name('subjects.create');
            Route::post('subjects', 'store')->name('subjects.store');
            Route::get('subjects/{id}', 'show')->name('subjects.show');
            Route::get('subjects/{id}/edit', 'edit')->name('subjects.edit');
            Route::get('subjects/series/{board_id}', 'getSeriesByBoard')->name('subjects.series');
            Route::put('subjects/{id}', 'update')->name('subjects.update');
            Route::delete('subjects/{id}', 'destroy')->name('subjects.destroy');
        });

        // Chapters
        Route::controller(ChapterController::class)->group(function () {
            Route::get('chapters', 'index')->name('chapters.index');
            Route::get('chapters/create', 'CreatePage')->name('chapters.create');
            Route::post('chapters', 'createChapter')->name('chapters.store');
            Route::get('chapters/{id}/edit', 'editChapter')->name('chapters.edit');
            Route::put('chapters/{id}', 'update')->name('chapters.update');
            Route::delete('chapters/{id}', 'destroy')->name('chapters.destroy');
        });

        // CodingLanguages
             Route::controller(CodeLanguageController::class)->group(function () {
                Route::get("coding-lanuages", "index")->name("coding-languages.index");
                Route::get('coding-lanuages/create', 'creatPage')->name('coding-lanuages.create');
                Route::post('coding-lanuages/store', 'store')->name('coding-lanuages.store');
                Route::get('coding-lanuages/{id}/edit', 'editLangauge')->name('coding-lanuages.edit');
                Route::put('coding-lanuages/{id}', 'update')->name('coding-lanuages.update');
                Route::delete('coding-lanuages/{id}', 'destroy')->name('coding-lanuages.destroy');
             });

















        // Classes routes
        Route::controller(ClassesController::class)->group(function () {
            Route::get('classes', 'index')->name('classes.index');
            Route::get('classes/create', 'create')->name('classes.create');
            Route::post('classes', 'store')->name('classes.store');
            Route::get('classes/{id}', 'show')->name('classes.show');
            Route::get('classes/{id}/edit', 'edit')->name('classes.edit');
            Route::put('classes/{id}', 'update')->name('classes.update');
            Route::delete('classes/{id}', 'destroy')->name('classes.destroy');
        });

        // Section routes
        Route::controller(SectionController::class)->group(function () {
            Route::get('sections', 'index')->name('sections.index');
            Route::get('sections/create', 'create')->name('sections.create');
            Route::post('sections', 'store')->name('sections.store');
            Route::get('sections/{id}', 'show')->name('sections.show');
            Route::get('sections/{id}/edit', 'edit')->name('sections.edit');
            Route::put('sections/{id}', 'update')->name('sections.update');
            Route::delete('sections/{id}', 'destroy')->name('sections.destroy');
        });

        // Content routes
        Route::controller(ContentController::class)->group(function () {
            Route::get('contents', 'index')->name('contents.index');
            Route::get('contents/create', 'create')->name('contents.create');
            Route::post('contents', 'store')->name('contents.store');
            Route::get('contents/{id}', 'show')->name('contents.show');
            Route::get('contents/{id}/edit', 'edit')->name('contents.edit');
            Route::put('contents/{id}', 'update')->name('contents.update');
            Route::delete('contents/{id}', 'destroy')->name('contents.destroy');
        });

        // Book routes
        Route::controller(BookController::class)->group(function () {
            Route::get('books', 'index')->name('books.index');
            Route::get('books/create', 'create')->name('books.create');
            Route::post('books', 'store')->name('books.store');
            Route::get('books/{id}', 'show')->name('books.show');
            Route::get('books/{id}/edit', 'edit')->name('books.edit');
            Route::put('books/{id}', 'update')->name('books.update');
            Route::delete('books/{id}', 'destroy')->name('books.destroy');
        });

        // Book Content Files
        Route::controller(BookContentFileController::class)->group(function () {
            Route::get('books-content-file', 'allBookContent')->name('books.content.file.all');
            Route::get('books-content-file/id/{id}', 'index')->name('books.content.file.index');
            Route::get('books-content-file/create/{id}', 'create')->name('books.content.file.create');
            Route::get('books-content-file/subjects/{seriesId}', 'getSubjectsBySeries')->name('books.content.file.subjects');
            Route::get('books-content-file/books/{subject_id}', 'getBooksBySubject')->name('books.content.file.books');
            Route::get('get-subjects-by-board/{board_id}', 'getSubjectsByBoard')->name('get.subjects.by.board');
            Route::get('get-books-by-subject/{subject_id}', 'getBooksBySubject')->name('get.books.by.subject');
            Route::post('books-content-file', 'store')->name('books.content.file.store');
            Route::get('books-content-file/edit/{id}', 'edit')->name('books.content.file.edit');
            Route::put('books-content-file/{id}', 'update')->name('books.content.file.update');
            Route::delete('books-content-file/{id}', 'destroy')->name('books.content.file.destroy');
        });

        // Teacher routes
        Route::controller(TeacherController::class)->group(function () {
            Route::get('teachers', 'index')->name('teachers.index');
            Route::get('teachers/{id}/edit', 'edit')->name('teachers.edit');
            Route::put('teachers/{id}', 'update')->name('teachers.update');
            Route::delete('teachers/{id}', 'destroy')->name('teachers.destroy');

        });

        // Student routes
        Route::controller(StudentController::class)->group(function () {
            Route::get('students', 'index')->name('students.index');
            Route::get('students/{id}/edit', 'edit')->name('students.edit');
            Route::get('get-sections-by-class/{id}', 'getSectionsByClass')->name('get.sections.by.class');
            Route::put('students/{id}', 'update')->name('students.update');
            Route::delete('students/{id}', 'destroy')->name('students.destroy');
        });

        // Teacher Course routes
        Route::controller(TeacherCourseController::class)->group(function () {
            Route::get('teacher-courses', 'getSubjectId')->name('teacher.courses');
            // Route::get('teacher-courses/{subject_id}', 'index')->name('teacher.courses.index');
        });

        // Assesments routes
        Route::controller(AssesmentController::class)->group(function () {
            Route::get('/test-questions', 'index')->name('assesments.index');
            Route::post('/upload-test-questions', 'upload')->name('upload.test.questions');
            Route::post('/test-template/{id}', 'deleteTest')->name('delete.test.template');
            Route::get('/test/{id}/questions', 'getQuestions')->name('get.test.questions');
        });

        // AJAX Routes for Dynamic Dropdowns
        Route::get('/get-series/{board_id}', [AssesmentController::class, 'getSeries'])->name('get.series.by.board');
        Route::get('/get-subjects/{board_id}', [AssesmentController::class, 'getsubjects'])->name('get.subjects.by.board');
        Route::get('/get-books/{subject_id}', [AssesmentController::class, 'getBooks'])->name('get.books.by.subject');
        Route::get('/get-chapters/{book_id}', [AssesmentController::class, 'getchapter'])->name('get.chapter.by.book');

        Route::get('get-series-by-board/{boardId}', [TeacherController::class, 'getSeriesByBoard'])->name('teachers.series');
        Route::get('get-subjects-by-series', [TeacherController::class, 'getSubjectsBySeries'])->name('teachers.subjects');

        // Book RAG Document Upload Route
        Route::controller(BookRagDocumentController::class)->group(function () {
            Route::get('books-rag-documents', 'index')->name('books.rag.documents.index');
            Route::get('books-rag-documents/create', 'create')->name('books.rag.documents.create');
            Route::post('books-rag-documents/upload-txt', 'uploadTxt')->name('books.rag.documents.upload.txt');
            Route::post('books-rag-documents/delete/{id}', 'delete')->name('books.rag.documents.delete');
        });
    });
