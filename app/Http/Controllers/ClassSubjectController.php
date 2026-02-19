<?php
namespace App\Http\Controllers;

use App\Models\ClassSubject;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ClassSubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ClassSubject::with(['classroom', 'subject', 'teacher']);
        if ($request->filled('classroom_id')) $query->where('classroom_id', $request->classroom_id);
        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id'   => 'required|exists:subjects,id',
            'teacher_id'   => 'required|exists:teachers,id',
        ]);

        $cs = ClassSubject::create($data);
        return response()->json($cs->load(['classroom', 'subject', 'teacher']), 201);
    }

    public function update(Request $request, ClassSubject $classSubject): JsonResponse
    {
        $data = $request->validate(['teacher_id' => 'required|exists:teachers,id']);
        $classSubject->update($data);
        return response()->json($classSubject);
    }

    public function destroy(ClassSubject $classSubject): JsonResponse
    {
        $classSubject->delete();
        return response()->json(['message' => 'Class subject removed.']);
    }
}