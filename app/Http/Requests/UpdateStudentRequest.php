<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        $id = $this->route('student')->id;
        return [
            'admission_number' => "sometimes|string|unique:students,admission_number,{$id}",
            'admission_date'   => 'sometimes|date',
            'first_name'       => 'sometimes|string|max:100',
            'last_name'        => 'sometimes|string|max:100',
            'date_of_birth'    => 'nullable|date',
            'gender'           => 'sometimes|in:male,female,other',
            'email'            => "sometimes|email|unique:students,email,{$id}",
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
        ];
    }
}

