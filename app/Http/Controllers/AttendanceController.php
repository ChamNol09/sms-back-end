<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::with(['student', 'classroom']);

        if ($request->filled('classroom_id')) $query->where('classroom_id', $request->classroom_id);
        if ($request->filled('student_id'))   $query->where('student_id', $request->student_id);
        if ($request->filled('date'))         $query->whereDate('date', $request->date);

        return response()->json($query->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'records'                => 'required|array',
            'records.*.student_id'   => 'required|exists:students,id',
            'records.*.classroom_id' => 'required|exists:classrooms,id',
            'records.*.date'         => 'required|date',
            'records.*.status'       => 'required|in:present,absent,late',
        ]);

        $created = [];
        foreach ($data['records'] as $record) {
            $created[] = Attendance::updateOrCreate(
                ['student_id' => $record['student_id'], 'classroom_id' => $record['classroom_id'], 'date' => $record['date']],
                ['status' => $record['status']]
            );
        }

        return response()->json($created, 201);
    }

    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $data = $request->validate(['status' => 'required|in:present,absent,late']);
        $attendance->update($data);
        return response()->json($attendance);
    }

    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();
        return response()->json(['message' => 'Attendance record deleted.']);
    }
}