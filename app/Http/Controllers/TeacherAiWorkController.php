<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherAssessments\StoreTeacherAiWorkRequest;
use App\Http\Requests\TeacherAssessments\UpdateTeacherAiWorkRequest;
use App\Services\TeacherAiWorkService;
use Illuminate\Http\Request;

class TeacherAiWorkController extends Controller
{
    public  function __construct(private TeacherAiWorkService $teacherAiWorkService)
    {
    }

     public function getAiCratedTest(int $teacherId, int $testTemplateId){

        $testTemplate = $this->teacherAiWorkService->getAiCratedTest($teacherId, $testTemplateId);
        return response()->json($testTemplate);
     }
     public function create(StoreTeacherAiWorkRequest $request){
        return $this->teacherAiWorkService->createAiWork($request->validated());
     }
     public function update( int $teacherId, int $testTemplateId,UpdateTeacherAiWorkRequest $request,){
        return $this->teacherAiWorkService->updateAiWork($teacherId, $testTemplateId, $request->validated());
     }
     public function delete(int $teacherId, int $testTemplateId){
        return $this->teacherAiWorkService->deleteAiWork($teacherId, $testTemplateId);
     }
}
