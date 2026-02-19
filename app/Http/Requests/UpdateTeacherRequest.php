<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        $id = $this->route('teacher')->id;
        return [
            'employee_id'    => "sometimes|string|unique:teachers,employee_id,{$id}",
            'specialization' => 'nullable|string',
            'date_joined'    => 'sometimes|date',
            'first_name'     => 'sometimes|string|max:100',
            'last_name'      => 'sometimes|string|max:100',
            'gender'         => 'sometimes|in:male,female,other',
            'email'          => "sometimes|email|unique:teachers,email,{$id}",
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
        ];
    }
}
