<?php
namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Subject::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('subject_name', 'like', "%$s%")->orWhere('subject_code', 'like', "%$s%");
        }
        return response()->json($query->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'subject_name' => 'required|string',
            'subject_code' => 'required|string|unique:subjects,subject_code',
            'credits'      => 'required|integer|min:1|max:10',
        ]);
        return response()->json(Subject::create($data), 201);
    }

    public function show(Subject $subject): JsonResponse
    {
        return response()->json($subject);
    }

    public function update(Request $request, Subject $subject): JsonResponse
    {
        $data = $request->validate([
            'subject_name' => 'sometimes|string',
            'subject_code' => 'sometimes|string|unique:subjects,subject_code,' . $subject->id,
            'credits'      => 'sometimes|integer|min:1|max:10',
        ]);
        $subject->update($data);
        return response()->json($subject);
    }

    public function destroy(Subject $subject): JsonResponse
    {
        $subject->delete();
        return response()->json(['message' => 'Subject deleted.']);
    }
}
