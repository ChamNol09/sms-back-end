<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'employee_id'    => $this->employee_id,
            'full_name'      => $this->full_name,
            'first_name'     => $this->first_name,
            'last_name'      => $this->last_name,
            'specialization' => $this->specialization,
            'date_joined'    => $this->date_joined?->toDateString(),
            'date_of_birth'  => $this->date_of_birth?->toDateString(),
            'gender'         => $this->gender,
            'email'          => $this->email,
            'phone'          => $this->phone,
            'address'        => $this->address,
        ];
    }
}
