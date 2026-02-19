<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use SoftDeletes;
    protected $fillable = ['student_id', 'classroom_id', 'enrollment_date'];
    protected $casts = ['enrollment_date' => 'date'];

    public function student()   { return $this->belongsTo(Student::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
}