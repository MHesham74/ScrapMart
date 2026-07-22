<?php

namespace App\Http\Requests\DashBoard\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateAdminRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|regex:/^01[0125][0-9]{8}$/|unique:admins,phone',
            'email' => 'required|string|max:255|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ];
    }
}
