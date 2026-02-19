<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classroom extends Model
{
    use SoftDeletes;
    protected $fillable = ['class_name', 'section', 'capacity', 'homeroom_teacher_id', 'academic_year_id'];

    public function academicYear()     { return $this->belongsTo(AcademicYear::class); }
    public function homeroomTeacher()  { return $this->belongsTo(Teacher::class, 'homeroom_teacher_id'); }
    public function enrollments()      { return $this->hasMany(Enrollment::class); }
    public function classSubjects()    { return $this->hasMany(ClassSubject::class); }
    public function attendances()      { return $this->hasMany(Attendance::class); }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
                    ->withPivot('enrollment_date')
                    ->withTimestamps();
    }

    public function isFull(): bool
    {
        return $this->enrollments()->count() >= $this->capacity;
    }

    public function getCurrentEnrollmentCount(): int
    {
        return $this->enrollments()->count();
    }
}
