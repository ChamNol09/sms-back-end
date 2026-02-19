<?php
namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;


class GradeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Grade::with(['student', 'subject']);

        if ($request->filled('student_id')) $query->where('student_id', $request->student_id);
        if ($request->filled('subject_id')) $query->where('subject_id', $request->subject_id);
        if ($request->filled('exam_type'))  $query->where('exam_type', $request->exam_type);

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'score'      => 'required|numeric|min:0',
            'max_score'  => 'required|numeric|min:1',
            'exam_type'  => 'required|in:quiz,midterm,final',
        ]);

        if ($data['score'] > $data['max_score']) {
            return response()->json(['message' => 'Score cannot exceed max score.'], 422);
        }

        $grade = Grade::create($data);
        return response()->json($grade->load(['student', 'subject']), 201);
    }

    public function update(Request $request, Grade $grade): JsonResponse
    {
        $data = $request->validate([
            'score'     => 'sometimes|numeric|min:0',
            'max_score' => 'sometimes|numeric|min:1',
            'exam_type' => 'sometimes|in:quiz,midterm,final',
        ]);

        $newScore    = $data['score']     ?? $grade->score;
        $newMaxScore = $data['max_score'] ?? $grade->max_score;

        if ($newScore > $newMaxScore) {
            return response()->json(['message' => 'Score cannot exceed max score.'], 422);
        }

        $grade->update($data);
        return response()->json($grade);
    }

    public function destroy(Grade $grade): JsonResponse
    {
        $grade->delete();
        return response()->json(['message' => 'Grade deleted.']);
    }
}