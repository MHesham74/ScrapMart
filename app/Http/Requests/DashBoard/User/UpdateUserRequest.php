<?php

namespace App\Http\Requests\DashBoard\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;



class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user') ?? $this->route('id');
        return [
            'name'        => 'required|string|max:255',
            'email'       => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone'       => ['required', 'string', 'max:13', Rule::unique('users', 'phone')->ignore($userId)],
            'city'        => 'required|string|max:255',
            'region'      => 'required|string|max:255',
            'address'     => 'required|string|max:255|min:10',
        ];
    }
}
