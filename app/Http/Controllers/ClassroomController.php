<?php
namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;


class ClassroomController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Classroom::with(['homeroomTeacher', 'academicYear'])
                          ->withCount('enrollments');

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        return response()->json($query->paginate($request->query('per_page', 15)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'class_name'           => 'required|string',
            'section'              => 'required|string',
            'capacity'             => 'required|integer|min:1',
            'homeroom_teacher_id'  => 'nullable|exists:teachers,id',
            'academic_year_id'     => 'required|exists:academic_years,id',
        ]);
        return response()->json(Classroom::create($data), 201);
    }

    public function show(Classroom $classroom): JsonResponse
    {
        $classroom->load(['homeroomTeacher', 'academicYear', 'classSubjects.subject', 'classSubjects.teacher']);
        return response()->json($classroom);
    }

    public function update(Request $request, Classroom $classroom): JsonResponse
    {
        $data = $request->validate([
            'class_name'          => 'sometimes|string',
            'section'             => 'sometimes|string',
            'capacity'            => 'sometimes|integer|min:1',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'academic_year_id'    => 'sometimes|exists:academic_years,id',
        ]);
        $classroom->update($data);
        return response()->json($classroom);
    }

    public function destroy(Classroom $classroom): JsonResponse
    {
        $classroom->delete();
        return response()->json(['message' => 'Classroom deleted.']);
    }
}