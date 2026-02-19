<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'start_date', 'end_date', 'is_current'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_current' => 'boolean'];

    // Ensure only one current academic year
    protected static function booted(): void
    {
        static::saving(function (AcademicYear $year) {
            if ($year->is_current) {
                static::where('id', '!=', $year->id ?? 0)->update(['is_current' => false]);
            }
        });
    }

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }

    public static function getCurrent(): ?self
    {
        return static::where('is_current', true)->first();
    }
}