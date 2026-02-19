<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'user_id', 'employee_id', 'specialization', 'date_joined',
        'first_name', 'last_name', 'date_of_birth', 'gender',
        'email', 'phone', 'address',
    ];
    protected $casts = ['date_joined' => 'date', 'date_of_birth' => 'date'];

    public function user()       { return $this->belongsTo(User::class); }
    public function classrooms() { return $this->hasMany(Classroom::class, 'homeroom_teacher_id'); }
    public function classSubjects() { return $this->hasMany(ClassSubject::class); }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
