<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatisticsController extends Controller
{
    public function __construct(private readonly StatisticsService $statsService) {}

    public function dashboard(): JsonResponse
    {
        return response()->json($this->statsService->getDashboardOverview());
    }

    public function enrollment(Request $request): JsonResponse
    {
        return response()->json(
            $this->statsService->getEnrollmentStats($request->query('academic_year_id'))
        );
    }

    public function gender(): JsonResponse
    {
        return response()->json($this->statsService->getGenderStats());
    }

    public function studentGrades(int $studentId): JsonResponse
    {
        return response()->json($this->statsService->getStudentGradeStats($studentId));
    }
}
