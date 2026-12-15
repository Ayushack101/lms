<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherAssessments\StoreTeacherAiWorkRequest;
use App\Http\Requests\TeacherAssessments\UpdateTeacherAiWorkRequest;
use App\Services\TeacherAiWorkService;

class TeacherAiWorkController extends Controller
{
    public function __construct(private TeacherAiWorkService $teacherAiWorkService) {}

    public function test(int $chapter_id, int $teacherid)
    {
        return $this->teacherAiWorkService->getTestsByBook($chapter_id, $teacherid);
    }

    public function getAiallCratedTest(int $teacherId)
    {
        return $this->teacherAiWorkService->getAiallassignedTest($teacherId);
    }

    public function create(StoreTeacherAiWorkRequest $request)
    {
        return $this->teacherAiWorkService->createAiWork($request->validated());
    }

    public function update(int $teacherId, int $testTemplateId, UpdateTeacherAiWorkRequest $request)
    {
        return $this->teacherAiWorkService->updateAiWork($teacherId, $testTemplateId, $request->validated());
    }

    public function delete(int $teacherId, int $assessmentId)
    {
        return $this->teacherAiWorkService->deleteAiWork($teacherId, $assessmentId);
    }
}
