<?php

namespace App\Http\Requests\DashBoard\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $adminId = $this->route('admin');
        return [
            'name'  => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('admins', 'email')->ignore($adminId),
            ],
            'phone' => [
                'sometimes',
                'required',
                'regex:/^01[0125][0-9]{8}$/',
                Rule::unique('admins', 'phone')->ignore($adminId),
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:6', 'confirmed'],
        ];
    }
}
