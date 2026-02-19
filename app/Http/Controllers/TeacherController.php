<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Http\Resources\TeacherResource;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class TeacherController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Teacher::with('user');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%$s%")
                  ->orWhere('last_name', 'like', "%$s%")
                  ->orWhere('employee_id', 'like', "%$s%");
            });
        }

        $teachers = $query->paginate($request->get('per_page', 15));
        return response()->json(TeacherResource::collection($teachers)->response()->getData(true));
    }

    public function store(StoreTeacherRequest $request): JsonResponse
    {
        $teacher = Teacher::create($request->validated());
        return response()->json(new TeacherResource($teacher), 201);
    }

    public function show(Teacher $teacher): JsonResponse
    {
        $teacher->load(['classrooms', 'classSubjects.subject', 'classSubjects.classroom']);
        return response()->json(new TeacherResource($teacher));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher): JsonResponse
    {
        $teacher->update($request->validated());
        return response()->json(new TeacherResource($teacher));
    }

    public function destroy(Teacher $teacher): JsonResponse
    {
        $teacher->delete();
        return response()->json(['message' => 'Teacher deleted.']);
    }
}
