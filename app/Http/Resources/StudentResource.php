<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'admission_number' => $this->admission_number,
            'admission_date'   => $this->admission_date?->toDateString(),
            'full_name'        => $this->full_name,
            'first_name'       => $this->first_name,
            'last_name'        => $this->last_name,
            'date_of_birth'    => $this->date_of_birth?->toDateString(),
            'gender'           => $this->gender,
            'email'            => $this->email,
            'phone'            => $this->phone,
            'address'          => $this->address,
            'gpa'              => $this->when($this->relationLoaded('grades'), fn () => $this->calculateGPA()),
            'enrollments'      => $this->when($this->relationLoaded('enrollments'), fn () => $this->enrollments->map(fn ($e) => [
                'classroom_id'  => $e->classroom_id,
                'classroom'     => $e->classroom?->class_name . ' - ' . $e->classroom?->section,
                'enrolled_date' => $e->enrollment_date?->toDateString(),
            ])),
        ];
    }
}
