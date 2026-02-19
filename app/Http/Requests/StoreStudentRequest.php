<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        return [
            'admission_number' => 'required|string|unique:students,admission_number',
            'admission_date'   => 'required|date',
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'required|string|max:100',
            'date_of_birth'    => 'nullable|date',
            'gender'           => 'required|in:male,female,other',
            'email'            => 'required|email|unique:students,email',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'user_id'          => 'nullable|exists:users,id',
        ];
    }
}
