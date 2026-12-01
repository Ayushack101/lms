<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentCoding\StoreStudentCodingRequest;
use App\Http\Resources\CodingResource;
use App\Services\StudentCodingService;
use Illuminate\Http\Request;

class StudentCodingController extends Controller
{
     public function __construct(private StudentCodingService $studentCodingService)
     {
     }

     public function getProjetcs(int $teacherId, int $classId, int $sectionId ){
          $projects =  $this->studentCodingService->getCreatedProject( $teacherId,  $classId, $sectionId);
          return CodingResource::collection($projects);
     }
     public function submitProject(int $projectId, int $studentId, StoreStudentCodingRequest $request){
          return $this->studentCodingService->attemptProject($projectId, $studentId,  $request->validated());
     }
}
