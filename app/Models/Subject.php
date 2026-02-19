<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use SoftDeletes;
    protected $fillable = ['subject_name', 'subject_code', 'credits'];

    public function classSubjects() { return $this->hasMany(ClassSubject::class); }
    public function grades()        { return $this->hasMany(Grade::class); }
}