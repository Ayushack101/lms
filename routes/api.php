<?php

use App\Http\Controllers\AIQuestionGeneratorController;
use App\Http\Controllers\AiStudyHelperController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\CodeCompilerController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\StudentAssessmentController;
use App\Http\Controllers\StudentAssignmentController;
use App\Http\Controllers\StudentCodingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentCourseController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAiWorkController;
use App\Http\Controllers\TeacherAssessmentController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\TeacherCodingController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherCourseController;
use Illuminate\Support\Facades\Route;

// Unauthorized routes
Route::post('login', [AuthController::class, 'apiLogin'])->name('api.login');
Route::get('boards', [BoardController::class, 'apiIndex']);
Route::get('series/{board_id}', [SeriesController::class, 'apiIndex']);
Route::get('subjects/{seriesId}', [SubjectController::class, 'apiIndex']);
Route::get('books/{subject_id}', [BookController::class, 'apiIndex']);
Route::get('classes', [ClassesController::class, 'apiIndex']);
Route::get('sections/{class_id}', [SectionController::class, 'apiIndex']);
Route::post('teachers', [TeacherController::class, 'store']);
Route::post('students', [StudentController::class, 'store']);
Route::get('teachers', [TeacherController::class, 'apiIndex']);

// Logout route
Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'apiLogout'])->name('api.logout');

Route::middleware('auth:sanctum')->group(function () {

    Route::controller(TeacherController::class)->group(function () {
        Route::get('teachers', 'apiIndex')->name('api.teachers.index');
        Route::get('teachers/{id}', 'apiShow')->name('api.teachers.show');
    });

    Route::controller(StudentController::class)->group(function () {
        Route::get('students', 'apiIndex')->name('api.students.index');
        Route::get('students/{id}', 'apiShow')->name('api.students.show');
    });

    // Teacher Course routes
    Route::controller(TeacherCourseController::class)->group(function () {
        Route::get('teacher/course/boards/{teacher_id}', 'boards');
        Route::get('teacher/course/series/{board_id}/{teacher_id}', 'series');
        Route::get('teacher/course/subjects/{series_id}/{teacher_id}', 'subjects');
        Route::get('teacher/course/books/{subject_id}/{teacher_id}', 'books');
        Route::get('teacher/course/classes/{book_id}/{teacher_id}', 'classes');
        Route::get('teacher/course/contents/{book_id}/{teacher_id}', 'contents');
        Route::get('teacher/course/content-files/{book_id}/{content_id}', 'contentFiles');
    });

    // Student Course routes
    Route::controller(StudentCourseController::class)->group(function () {
        Route::get('student/courses/{student_id}', 'teachersId');
        Route::get('student/courses/boards/{student_id}/{teacher_id}', 'boards');
        Route::get('student/courses/series/{board_id}/{teacher_id}', 'series');
        Route::get('student/courses/subjects/{series_id}/{teacher_id}', 'subjects');
        Route::get('student/courses/classes/{student_id}/{teacher_id}', 'classes');
        Route::get('student/courses/contents/{teacher_id}/{subject_id}/{class_id}', 'contents');
        Route::get('student/courses/content-files/{teacher_id}/{class_id}/{subject_id}/{content_id}', 'contentFiles');
    });

    // Teacher Assessment routes
    Route::controller(TeacherAssessmentController::class)->group(function () {
        Route::get('teacher/assigned-tests/series/{board_id}/{teacher_id}', 'series');
        Route::get('teacher/assigned-tests/subjects/{series_id}/{teacher_id}', 'subjects');
        Route::get('teacher/assigned-tests/books/{subject_id}/{teacher_id}', 'books');
        Route::get('teacher/assigned-tests/chapters/{book_id}', 'chapters');
        Route::get('teacher/assigned-tests/books/{book_id}', 'class');
        Route::get('teacher/assigned-tests/tests/{chapter_id}', 'tests');
        // assign assessment routes
        Route::post('teacher/assigned-tests/create', 'AssignAssessment');
        Route::get('teacher/assigned-tests/all-assigned/{teacher_id}', 'getAssignedAssessments');
        Route::post('teacher/assigned-tests/assigned/edit/{id}', 'editAssignedAssessment');
        Route::get('teacher/assigned-tests/assigned/delete/{id}', 'deleteAssignedAssessment');

        // Sumbited work
        Route::get('teacher/assigned-tests/submittedassessment/{teacehrId}/{bookId}/{sectionId}', 'getSubmittedWork');
        Route::get('teacher/assessment/class/{teacherid}', 'teacherClass');
        Route::post('teacher/assigned-tests/updateassessment/{assessmentId}/{studentId}', 'editSubmittedWork');
    });

    //  Student Assessment routes
    Route::controller(StudentAssessmentController::class)->group(function () {
        Route::get('student/assigned-tests/all-assigned/{teacherId}/{classId}/{sectionId}', 'index');
        Route::get('student/assigned-tests/question/{assessmentId}', 'getquestions');
        Route::post('student/assigned-tests/attempt/{assessmentId}/{studentId}', 'attemptAssessment');

        // Submitted work
        Route::get('student/assigned-tests/answers/{attemptId}', 'getAnswerByAttemptId');
    });

    // Teacher AI Work routes
    Route::controller(TeacherAiWorkController::class)->group(function () {
        Route::get('teacher/ai-work/test/{chapter_id}/{teacher_id}', 'test');
        Route::get('teacher/ai-work/alltests/{teacherId}', 'getAiallCratedTest');
        Route::post('teacher/ai-work/create', 'create');  // New Creation
        Route::put('teacher/ai-work/update/{teacherId}/{testTemplateId}', 'update');
        Route::delete('teacher/ai-work/delete/{teacherId}/{assessmentId}', 'delete');

    });

    //  Teacher Assessment routes
    Route::controller(TeacherAssignmentController::class)->group(function () {
        Route::get('teacher/assignments/series/{board_id}/{teacher_id}', 'series');
        Route::get('teacher/assignments/subjects/{seried_id}/{teacher_id}', 'subjects');
        Route::get('teacher/assignments/books/{teacher_id}/{subject_id}', 'books');
        Route::get('teacher/assignments/chapters/{book_id}', 'chapters');
        Route::get('teacher/assignments/classes/{book_id}', 'class');

        Route::get('teacher/assignments/all-assigned/{teacher_id}', 'getAssignedAssessments');
        Route::get('teacher/assignments/questions/{assignment_id}', 'getAssignedQuestion');
        Route::post('teacher/assignments/create', 'assignAssignment');
        Route::post('teacher/assignments/assigned/edit/{assignment_id}', 'editAssignedAssignment');
        Route::get('teacher/assignments/assigned/delete/{assignment_id}', 'deleteAssignment');

        // Submitted work
        Route::get('teacher/assignments/studentanswers/{teacher_id}/{book_id}/{section_id}', 'getSubmittedAssignments');
        Route::post('teacher/assignments/feedback', 'storeTeacherfeedback');
    });

    // Student Assignment routes
    Route::controller(StudentAssignmentController::class)->group(function () {
        Route::get('student/assignments/all-assigned/{teacherId}/{classId}/{sectionId}', 'getAssignedAssignment');
        Route::get('student/assignments/questions/{assignmentId}', 'getquestions');
        Route::post('student/assignments/attempt/{assignmentId}/{studentId}', 'attemptAssignment');

        // Sumbited work
        Route::get('student/assignments/answers/{attemptId}', 'getAnswerByAttemptId');

    });

    // Calendar routes
    Route::controller(CalendarController::class)->group(function () {
        Route::get('teacher/calendar/series/{board_id}/{teacher_id}', 'series');
        Route::get('teacher/calendar/subjects/{seriesId}/{teacherId}', 'subjects');
        Route::get('teacher/calendar/books/{subjectId}/{teacherId}', 'books');
        Route::get('teacher/calendar/classes/{bookId}', 'classes');

        Route::get('teacher/calendar/all-events/{teacherId}', 'getAllEvents');
        Route::post('teacher/calendar/events/create', 'createEvent');
        Route::put('teacher/calendar/events/{eventId}', 'updateEvent');
        Route::delete('teacher/calendar/events/delete/{eventId}', 'deleteEvent');

        // Student side calendar events
        Route::get('student/calendar/all-events/{teacherId}/{classId}/{sectionId}', 'getStudentEvents');
    });

    //  Coding Lab
    Route::controller(CodeCompilerController::class)->group(function () {
        Route::post('/coding-lab/run', 'run');
    });

    // Teacher Coding lab
    Route::controller(TeacherCodingController::class)->group(function () {
        Route::get('teacher/coding/series/{board_id}/{teacher_id}', 'series');
        Route::get('teacher/coding/subjects/{seriesid}/{teacher_id}', 'subjects');
        Route::get('teacher/coding/books/{subject_id}/{teacher_id}', 'books');
        Route::get('teacher/coding/classes/{book_id}', 'class');
        Route::get('teacher/coding/langauge/{bookId}', 'language');
        Route::get('teacher/coding/student-langauge/{teacherId}/{studentId}', 'Studentlanguage');

        Route::post('teacher/coding/project/create', 'createproject');
        Route::get('teacher/coding/created-project/{teacher_id}', 'CreatedProjects');
        Route::post('teacher/coding/project/edit/{project_id}', 'updateProject');
        Route::get('teacher/coding/project/delete/{project_id}', 'deleteProject');
        Route::delete('teacher/coding/project/delete/{project_id}', 'deleteProject');
        // Submitted work
        Route::get('teacher/coding/submitted-project/{teacher_id}/{book_id}/{section_id}', 'getSubmittedproject');
        Route::post('teacher/coding/submitted-project/update', 'updateSubmittedproject');
    });

    // Student Coding Lab
    Route::controller(StudentCodingController::class)->group(function () {
        Route::get('student/coding/created-project/{teacher_id}/{class_id}/{section_id}', 'getProjetcs');
        Route::post('student/coding/project/attempt/{project_id}/{student_id}', 'submitProject');
    });

    // AI Question Generation Route
    Route::controller(AIQuestionGeneratorController::class)->group(function () {
        Route::post('/generate-questions', 'generate')->name('generate.questions');
    });

    Route::controller(AiStudyHelperController::class)->group(function () {
        Route::post('/ai-study-helper/chat', 'chat')->name('ai.study.helper.chat');
        Route::get('/ai-study-helper/conversations', 'index')->name('ai.study.helper.conversations');
        Route::get('/ai-study-helper/conversations/{id}', 'show')->name('ai.study.helper.conversation.show');
        Route::delete('/ai-study-helper/conversations/{id}', 'destroy')->name('ai.study.helper.conversation.destroy');

        // Series, Subject, Book, Chapter
        Route::get('/ai-study-helper/series/{board_id}/{teacher_id}', 'series');
        Route::get('/ai-study-helper/subject/{series_id}/{teacher_id}', 'subjects');
        Route::get('/ai-study-helper/book/{subject_id}/{teacher_id}', 'books');
        Route::get('/ai-study-helper/chapter/{book_id}', 'chapters');

    });
});
