<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassSubject extends Model
{
    use SoftDeletes;
    protected $fillable = ['classroom_id', 'subject_id', 'teacher_id'];

    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function subject()   { return $this->belongsTo(Subject::class); }
    public function teacher()   { return $this->belongsTo(Teacher::class); }
}
