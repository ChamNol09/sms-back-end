<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Enrollment;
use App\Http\Controllers\Controller;


class EnrollmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Enrollment::with(['student', 'classroom.academicYear']);

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        return response()->json($query->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'classroom_id'=> 'required|exists:classrooms,id',
        ]);

        $student   = Student::findOrFail($data['student_id']);
        $classroom = Classroom::findOrFail($data['classroom_id']);

        try {
            $enrollment = $student->enroll($classroom);
            return response()->json($enrollment->load(['student', 'classroom']), 201);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Enrollment $enrollment): JsonResponse
    {
        $enrollment->delete();
        return response()->json(['message' => 'Enrollment removed.']);
    }
}
