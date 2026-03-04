<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $adminId = User::query()->value('id');

        return [
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($adminId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Please enter a new email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'That email address is already in use.',
        ];
    }
}
