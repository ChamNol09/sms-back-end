<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'user_id', 'admission_number', 'admission_date',
        'first_name', 'last_name', 'date_of_birth', 'gender',
        'email', 'phone', 'address',
    ];
    protected $casts = ['admission_date' => 'date', 'date_of_birth' => 'date'];

    public function user()        { return $this->belongsTo(User::class); }
    public function grades()      { return $this->hasMany(Grade::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'enrollments')
                    ->withPivot('enrollment_date')
                    ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Calculate the student's GPA based on grades.
     */
    public function calculateGPA(): float
    {
        $grades = $this->grades()->get();
        if ($grades->isEmpty()) return 0.0;

        $totalPoints = $grades->sum(function (Grade $grade) {
            $percentage = ($grade->score / $grade->max_score) * 100;
            return $this->getGradePoints($percentage);
        });

        return round($totalPoints / $grades->count(), 2);
    }

    private function getGradePoints(float $percentage): float
    {
        return match (true) {
            $percentage >= 90 => 4.0,
            $percentage >= 80 => 3.0,
            $percentage >= 70 => 2.0,
            $percentage >= 60 => 1.0,
            default           => 0.0,
        };
    }

    /**
     * Enroll student in a classroom (with business rule checks).
     */
    public function enroll(Classroom $classroom): Enrollment
    {
        if ($classroom->isFull()) {
            throw new \RuntimeException("Classroom {$classroom->class_name} is full.");
        }

        $exists = $this->enrollments()->where('classroom_id', $classroom->id)->exists();
        if ($exists) {
            throw new \RuntimeException("Student is already enrolled in this classroom.");
        }

        return $this->enrollments()->create([
            'classroom_id'    => $classroom->id,
            'enrollment_date' => now()->toDateString(),
        ]);
    }
}
