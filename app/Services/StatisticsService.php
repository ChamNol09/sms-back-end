<?php
namespace App\Services;

use App\Models\{Student, Teacher, Classroom, Enrollment, Grade, AcademicYear};
use Illuminate\Support\Facades\DB;

class StatisticsService
{
    /**
     * Dashboard overview cards.
     */
    public function getDashboardOverview(): array
    {
        $currentYear = AcademicYear::getCurrent();

        return [
            'total_students'   => Student::count(),
            'total_teachers'   => Teacher::count(),
            'total_classrooms' => Classroom::count(),
            'current_year'     => $currentYear?->name ?? 'Not set',
            'male_students'    => Student::where('gender', 'male')->count(),
            'female_students'  => Student::where('gender', 'female')->count(),
            'average_gpa'      => $this->getAverageGPA(),
        ];
    }

    /**
     * Enrollment statistics: students per classroom.
     */
    public function getEnrollmentStats(?int $academicYearId = null): array
    {
        $query = Classroom::withCount('enrollments')
                          ->with('academicYear');

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        $classrooms = $query->get();

        return [
            'total_students'      => Student::count(),
            'students_per_class'  => $classrooms->map(fn ($c) => [
                'classroom' => "{$c->class_name} - {$c->section}",
                'count'     => $c->enrollments_count,
                'capacity'  => $c->capacity,
            ]),
            'per_academic_year'   => $this->getStudentsPerAcademicYear(),
            'monthly_enrollment'  => $this->getMonthlyEnrollment(),
        ];
    }

    /**
     * Students per academic year.
     */
    private function getStudentsPerAcademicYear(): array
    {
        return AcademicYear::withCount(['classrooms as student_count' => function ($q) {
            $q->join('enrollments', 'enrollments.classroom_id', '=', 'classrooms.id')
              ->whereNull('enrollments.deleted_at');
        }])->get()->map(fn ($y) => [
            'year'  => $y->name,
            'count' => $y->student_count,
        ])->toArray();
    }

    /**
     * Monthly enrollment counts for the past 12 months.
     */
    private function getMonthlyEnrollment(): array
    {
        return Enrollment::selectRaw("DATE_FORMAT(enrollment_date, '%Y-%m') as month, COUNT(*) as count")
                         ->where('enrollment_date', '>=', now()->subMonths(12))
                         ->groupBy('month')
                         ->orderBy('month')
                         ->pluck('count', 'month')
                         ->toArray();
    }

    /**
     * Gender statistics.
     */
    public function getGenderStats(): array
    {
        $total   = Student::count();
        $male    = Student::where('gender', 'male')->count();
        $female  = Student::where('gender', 'female')->count();
        $other   = Student::where('gender', 'other')->count();

        return [
            'total'          => $total,
            'male'           => $male,
            'female'         => $female,
            'other'          => $other,
            'male_pct'       => $total > 0 ? round($male / $total * 100, 1) : 0,
            'female_pct'     => $total > 0 ? round($female / $total * 100, 1) : 0,
            'other_pct'      => $total > 0 ? round($other / $total * 100, 1) : 0,
        ];
    }

    /**
     * Per-student grade statistics with GPA and distribution.
     */
    public function getStudentGradeStats(int $studentId): array
    {
        $student = \App\Models\Student::with('grades.subject')->findOrFail($studentId);
        $grades  = $student->grades;

        if ($grades->isEmpty()) {
            return [
                'student_id'   => $studentId,
                'full_name'    => $student->full_name,
                'gpa'          => 0,
                'average_score'=> 0,
                'total_subjects'=> 0,
                'distribution' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0],
                'per_subject'  => [],
            ];
        }

        $distribution = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
        foreach ($grades as $grade) {
            $distribution[$grade->letter_grade]++;
        }

        // Group by subject for bar chart
        $perSubject = $grades->groupBy('subject_id')->map(function ($subjectGrades) {
            $avg = $subjectGrades->avg(fn ($g) => $g->percentage);
            return [
                'subject' => $subjectGrades->first()->subject->subject_name,
                'average' => round($avg, 2),
            ];
        })->values();

        return [
            'student_id'    => $studentId,
            'full_name'     => $student->full_name,
            'gpa'           => $student->calculateGPA(),
            'average_score' => round($grades->avg(fn ($g) => $g->percentage), 2),
            'total_subjects'=> $grades->groupBy('subject_id')->count(),
            'distribution'  => $distribution,
            'per_subject'   => $perSubject,
        ];
    }

    /**
     * System-wide average GPA.
     */
    public function getAverageGPA(): float
    {
        $students = Student::has('grades')->get();
        if ($students->isEmpty()) return 0.0;

        $totalGpa = $students->sum(fn ($s) => $s->calculateGPA());
        return round($totalGpa / $students->count(), 2);
    }
}
