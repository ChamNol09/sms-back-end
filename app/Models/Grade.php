<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    use SoftDeletes;
    protected $fillable = ['student_id', 'subject_id', 'score', 'max_score', 'exam_type'];

    protected static function booted(): void
    {
        static::saving(function (Grade $grade) {
            if ($grade->score > $grade->max_score) {
                throw new \InvalidArgumentException("Score cannot exceed max_score.");
            }
        });
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }

    public function getLetterGradeAttribute(): string
    {
        $percentage = ($this->score / $this->max_score) * 100;
        return match (true) {
            $percentage >= 90 => 'A',
            $percentage >= 80 => 'B',
            $percentage >= 70 => 'C',
            $percentage >= 60 => 'D',
            default           => 'F',
        };
    }

    public function getPercentageAttribute(): float
    {
        return round(($this->score / $this->max_score) * 100, 2);
    }
}